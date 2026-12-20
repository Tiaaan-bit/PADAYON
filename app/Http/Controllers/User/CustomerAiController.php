<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CustomerAiConversation;
use App\Models\User;
use App\Services\User\CustomerAiService;
use App\Services\User\ElevenLabsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class CustomerAiController extends Controller
{
    private const MAX_MESSAGES_PER_CONVERSATION = 100;

    private const MAX_CONTEXT_MESSAGES = 20;

    public function __construct(private readonly CustomerAiService $ai, private readonly ElevenLabsService $elevenLabs) {}
    /**
     * Display Aira and the latest conversation.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $conversation = $user->customerAiConversations()->latest('id')->first();

        if (!$conversation) {
            $conversation = $user->customerAiConversations()->create([]);
        }

        $messages = $conversation
            ->messages()
            ->orderByDesc('id')
            ->limit(self::MAX_CONTEXT_MESSAGES)
            ->get(['role', 'content', 'created_at'])
            ->reverse()
            ->values()
            ->map(
                fn($message) => [
                    'role' => $message->role,
                    'content' => $message->content,
                    'created_at' => $message->created_at?->toISOString(),
                ],
            );

        return view('user.ai.index', [
            'messages' => $messages,
            'conversation' => $conversation,
        ]);
    }

    /**
     * Generate spoken audio for an Aira response.
     */
    public function speech(Request $request)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:5000'],
        ]);

        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json(
                [
                    'message' => 'Please log in to use Aira.',
                ],
                401,
            );
        }

        try {
            $audio = $this->elevenLabs->generate($validated['text']);

            return response($audio, 200, [
                'Content-Type' => 'audio/mpeg',
                'Content-Length' => (string) strlen($audio),
                'Cache-Control' => 'no-store, private',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (Throwable $exception) {
            Log::error('Aira speech generation failed.', [
                'user_id' => $user->getKey(),
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return response()->json(
                [
                    'message' => 'Aira voice is temporarily unavailable. You can still read the chat response.',
                ],
                503,
            );
        }
    }

    /**
     * Send a new customer message to Aira.
     */
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json(
                [
                    'message' => 'Please log in to use Aira.',
                ],
                401,
            );
        }

        try {
            $customerMessage = trim($validated['message']);

            if ($customerMessage === '') {
                return response()->json(
                    [
                        'message' => 'Please enter a message.',
                    ],
                    422,
                );
            }

            $result = DB::transaction(function () use ($user, $customerMessage) {
                // Serialize requests from the same customer.
                $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

                // Use the latest conversation as the current one.
                $conversation = $lockedUser->customerAiConversations()->latest('id')->first();

                if (!$conversation) {
                    $conversation = $lockedUser->customerAiConversations()->create([]);
                }

                $conversation = CustomerAiConversation::query()->whereKey($conversation->getKey())->lockForUpdate()->firstOrFail();

                // Retrieve the latest 19 previous messages.
                $history = $conversation
                    ->messages()
                    ->orderByDesc('id')
                    ->limit(self::MAX_CONTEXT_MESSAGES - 1)
                    ->get(['role', 'content'])
                    ->reverse()
                    ->values()
                    ->map(
                        fn($message) => [
                            'role' => $message->role,
                            'content' => $message->content,
                        ],
                    )
                    ->all();

                $messages = [
                    ...$history,
                    [
                        'role' => 'user',
                        'content' => $customerMessage,
                    ],
                ];

                // Generate Aira's reply.
                $reply = $this->ai->reply($lockedUser, $messages);

                // Resolve the recommended service using actual active database records.
                $recommendedServiceId = $this->ai->recommendedServiceId($reply);

                // Save both messages together.
                $conversation->messages()->createMany([
                    [
                        'role' => 'user',
                        'content' => $customerMessage,
                    ],
                    [
                        'role' => 'assistant',
                        'content' => $reply,
                    ],
                ]);

                // Keep only the latest 100 messages.
                $messageIdsToKeep = $conversation->messages()->latest('id')->limit(self::MAX_MESSAGES_PER_CONVERSATION)->pluck('id');

                $conversation->messages()->whereNotIn('id', $messageIdsToKeep)->delete();

                return [
                    'reply' => $reply,
                    'recommended_service_id' => $recommendedServiceId,
                ];
            }, 1);

            return response()->json($result);
        } catch (Throwable $exception) {
            Log::error('Customer AI request failed.', [
                'user_id' => $user->getKey(),
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return response()->json(
                [
                    'message' => 'Aira is temporarily unavailable. Please try again.',
                ],
                503,
            );
        }
    }

    /**
     * Start a new conversation without deleting previous conversations.
     */
    public function newConversation(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json(
                [
                    'message' => 'Please log in to use Aira.',
                ],
                401,
            );
        }

        try {
            $conversation = DB::transaction(function () use ($user) {
                $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

                return $lockedUser->customerAiConversations()->create([]);
            }, 1);

            return response()->json([
                'message' => 'A new conversation has been started.',
                'conversation_id' => $conversation->id,
            ]);
        } catch (Throwable $exception) {
            Log::error('Unable to create a new Aira conversation.', [
                'user_id' => $user->getKey(),
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return response()->json(
                [
                    'message' => 'Unable to start a new conversation. Please try again.',
                ],
                500,
            );
        }
    }

    /**
     * Clear messages from the current conversation.
     */
    public function clearConversation(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json(
                [
                    'message' => 'Please log in to use Aira.',
                ],
                401,
            );
        }

        try {
            DB::transaction(function () use ($user) {
                $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

                $conversation = $lockedUser->customerAiConversations()->latest('id')->first();

                if (!$conversation) {
                    $lockedUser->customerAiConversations()->create([]);

                    return;
                }

                $conversation = CustomerAiConversation::query()->whereKey($conversation->getKey())->lockForUpdate()->firstOrFail();

                $conversation->messages()->delete();
            }, 1);

            return response()->json([
                'message' => 'Your current conversation has been cleared.',
            ]);
        } catch (Throwable $exception) {
            Log::error('Unable to clear Aira conversation.', [
                'user_id' => $user->getKey(),
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return response()->json(
                [
                    'message' => 'Unable to clear your conversation. Please try again.',
                ],
                500,
            );
        }
    }
}
