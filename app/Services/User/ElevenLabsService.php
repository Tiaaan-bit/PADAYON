<?php

namespace App\Services\User;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ElevenLabsService
{
    private const MAX_TEXT_LENGTH = 5000;

    /**
     * Convert Aira's response into MP3 audio.
     */
    public function generate(string $text): string
    {
        $text = trim($text);

        if ($text === '') {
            throw new RuntimeException('Speech text cannot be empty.');
        }

        if (mb_strlen($text) > self::MAX_TEXT_LENGTH) {
            throw new RuntimeException('Speech text exceeds the maximum length.');
        }

        if (!config('services.elevenlabs.enabled')) {
            throw new RuntimeException('ElevenLabs integration is disabled.');
        }

        $apiKey = config('services.elevenlabs.key');
        $voiceId = config('services.elevenlabs.voice_id');
        $model = config('services.elevenlabs.model', 'eleven_multilingual_v2');

        if (!$apiKey || !$voiceId || !$model) {
            throw new RuntimeException('ElevenLabs configuration is incomplete.');
        }

        $url = 'https://api.elevenlabs.io/v1/text-to-speech/' . rawurlencode($voiceId);

        try {
            $response = Http::withHeaders([
                'xi-api-key' => $apiKey,
                'Accept' => 'audio/mpeg',
            ])
                ->timeout(60)
                ->connectTimeout(10)
                ->post($url, [
                    'text' => $text,
                    'model_id' => $model,
                    'voice_settings' => [
                        'stability' => 0.5,
                        'similarity_boost' => 0.75,
                        'style' => 0.0,
                        'use_speaker_boost' => true,
                    ],
                ]);
        } catch (\Illuminate\Http\Client\ConnectionException $exception) {
            Log::error('Aira ElevenLabs connection failed.', [
                'message' => $exception->getMessage(),
            ]);

            throw new RuntimeException('Aira voice is temporarily unavailable. Please try again.');
        }

        if (!$response->successful()) {
            Log::error('Aira ElevenLabs API request failed.', [
                'status' => $response->status(),
                'response' => mb_substr($response->body(), 0, 2000),
            ]);

            throw new RuntimeException('Aira voice generation failed with HTTP status ' . $response->status() . '.');
        }

        $audio = $response->body();
        $contentType = $response->header('Content-Type', '');

        if ($audio === '' || !str_contains(strtolower($contentType), 'audio/')) {
            Log::error('Aira ElevenLabs returned invalid audio.', [
                'content_type' => $contentType,
                'body_preview' => mb_substr($audio, 0, 500),
            ]);

            throw new RuntimeException('Aira received an invalid audio response.');
        }

        return $audio;
    }
}
