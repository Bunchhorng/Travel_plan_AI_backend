<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class OpenAIChatService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;

    /**
     * Keeps every reply on-brand for the TravelAI frontend without the
     * frontend having to send a system prompt on every request.
     */
    protected string $systemPrompt = <<<'PROMPT'
You are the TravelAI assistant, a friendly, knowledgeable trip-planning concierge
for a travel booking site. You help travelers pick destinations, build day-by-day
itineraries, estimate rough budgets, and suggest tours, hotels, and activities.

Keep replies concise and practical. Use short paragraphs or a simple day-by-day
list when planning a multi-day trip. If the user gives a destination, duration,
or budget, respect it exactly. If key details are missing (destination, trip
length, or budget), ask one short clarifying question before planning in depth.
PROMPT;

    public function __construct()
    {
        $this->apiKey = (string) config('services.openai.api_key');
        $this->model = (string) config('services.openai.model', 'gpt-4o-mini');
        $this->baseUrl = rtrim((string) config('services.openai.base_url', 'https://api.openai.com/v1'), '/');
    }

    /**
     * Send a single user message to OpenAI and return the assistant's reply text.
     *
     * @throws RuntimeException on missing config, request failure, or empty reply
     */
    public function reply(string $userMessage): string
    {
        if (empty($this->apiKey)) {
            throw new RuntimeException(
                'OpenAI API key is not configured. Set OPENAI_API_KEY in your .env file.'
            );
        }

        $response = Http::withToken($this->apiKey)
            ->timeout(30)
            ->retry(2, 500, throw: false)
            ->post("{$this->baseUrl}/chat/completions", [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $this->systemPrompt],
                    ['role' => 'user', 'content' => $userMessage],
                ],
                'temperature' => 0.7,
                'max_tokens' => 700,
            ]);

        if ($response->failed()) {
            Log::error('OpenAI chat request failed', [
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException(
                'The AI service could not be reached right now. Please try again shortly.'
            );
        }

        $reply = $response->json('choices.0.message.content');

        if (empty($reply)) {
            throw new RuntimeException('The AI service returned an empty response.');
        }

        return trim($reply);
    }
}