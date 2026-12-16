<?php

namespace App\Services\Therapist;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ElevenLabsService
{
    private const MAX_TEXT_LENGTH = 5000;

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

        if (!$response->successful()) {
            Log::error('ElevenLabs API returned an unsuccessful response.', [
                'status' => $response->status(),
                'response' => mb_substr($response->body(), 0, 2000),
            ]);

            throw new RuntimeException('ElevenLabs API request failed with HTTP status ' . $response->status() . '.');
        }

        $audio = $response->body();
        $contentType = $response->header('Content-Type', '');

        if ($audio === '' || !str_contains(strtolower($contentType), 'audio/')) {
            Log::error('ElevenLabs returned an invalid audio response.', [
                'content_type' => $contentType,
                'body_preview' => mb_substr($audio, 0, 500),
            ]);

            throw new RuntimeException('ElevenLabs did not return valid audio.');
        }

        return $audio;
    }
}
