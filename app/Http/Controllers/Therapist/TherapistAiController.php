<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Models\Therapists;
use App\Services\Therapist\ElevenLabsService;
use App\Services\Therapist\TherapistAiService;
use App\Services\Therapist\TherapistAppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class TherapistAiController extends Controller
{
    public function index(): View
    {
        $therapist = Auth::guard('therapist')->user();

        abort_unless($therapist instanceof Therapists, 401);

        return view('therapist.ai.index', compact('therapist'));
    }

    /**
     * Process therapist appointment questions.
     */
    public function chat(Request $request, TherapistAiService $ai, TherapistAppointmentService $appointments): JsonResponse
    {
        /** @var Therapists|null $therapist */
        $therapist = Auth::guard('therapist')->user();

        if (!$therapist instanceof Therapists) {
            return response()->json(
                [
                    'message' => 'Your therapist session has expired. Please sign in again.',
                ],
                401,
            );
        }

        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:10'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:1000'],
        ]);

        $messages = collect($validated['messages'])
            ->map(
                fn(array $message): array => [
                    'role' => $message['role'],
                    'content' => trim($message['content']),
                ],
            )
            ->values()
            ->all();

        // Reject empty messages.
        foreach ($messages as $message) {
            if ($message['content'] === '') {
                return response()->json(
                    [
                        'message' => 'Please enter a message before sending.',
                    ],
                    422,
                );
            }
        }

        // The latest message must be from the therapist.
        $lastMessage = $messages[array_key_last($messages)];

        if ($lastMessage['role'] !== 'user') {
            return response()->json(
                [
                    'message' => 'Please send a message to continue.',
                ],
                422,
            );
        }

        try {
            // Always classify using the latest question.
            $latestQuestion = $lastMessage['content'];

            // Retrieve only the authenticated therapist's appointments.
            $appointmentContext = $appointments->contextForQuestion($therapist, $latestQuestion);

            // Out-of-scope questions are handled by TherapistAiService
            // without sending a request to Groq.
            $answer = $ai->reply($messages, $appointmentContext);

            return response()->json([
                'reply' => $answer,
            ]);
        } catch (Throwable $exception) {
            Log::error('Therapist AI request failed.', [
                'therapist_id' => $therapist->getKey(),
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return response()->json(
                [
                    'message' => 'The AI assistant is temporarily unavailable. Please try again.',
                ],
                503,
            );
        }
    }

    /**
     * Generate ElevenLabs speech.
     */
    public function speak(Request $request, ElevenLabsService $elevenLabs): JsonResponse|\Illuminate\Http\Response
    {
        $therapist = Auth::guard('therapist')->user();

        if (!$therapist instanceof Therapists) {
            return response()->json(
                [
                    'message' => 'Your therapist session has expired. Please sign in again.',
                ],
                401,
            );
        }

        $validated = $request->validate([
            'text' => ['required', 'string', 'max:5000'],
        ]);

        $text = trim($validated['text']);

        if ($text === '') {
            return response()->json(
                [
                    'message' => 'Please provide text to convert into speech.',
                ],
                422,
            );
        }

        try {
            $audio = $elevenLabs->generate($text);

            return response($audio, 200, [
                'Content-Type' => 'audio/mpeg',
                'Content-Length' => (string) strlen($audio),
                'Cache-Control' => 'private, no-store, max-age=0',
                'Pragma' => 'no-cache',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (Throwable $exception) {
            Log::error('ElevenLabs speech generation failed.', [
                'therapist_id' => $therapist->getKey(),
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return response()->json(
                [
                    'message' => 'Voice generation failed. Please check the ElevenLabs configuration and try again.',
                ],
                503,
            );
        }
    }
}
