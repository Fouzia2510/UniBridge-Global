<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenRouterService
{
    public function generate(string $prompt): string
    {
        if (trim($prompt) === '') {
            throw new RuntimeException('A prompt is required.');
        }

        $key = config('openrouter.api_key');

        if (!$key) {
            throw new RuntimeException('OpenRouter API key is missing.');
        }

        $response = Http::withToken($key)
            ->acceptJson()
            ->timeout(90)
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => config('openrouter.model', 'openrouter/free'),
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
            ]);

        $response->throw();

        $answer = trim((string) $response->json('choices.0.message.content'));

        if ($answer === '') {
            throw new RuntimeException('OpenRouter returned an empty response.');
        }

        return $answer;
    }
}