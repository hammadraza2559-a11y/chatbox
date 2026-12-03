<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatApiTest extends TestCase
{
    public function test_chat_returns_openrouter_reply(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://openrouter.ai/api/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => ['content' => 'Hello! How can I help?'],
                ]],
            ]),
        ]);
        config(['services.openrouter.key' => 'test-key']);

        $this->postJson('/chat', ['message' => 'Hello'])
            ->assertOk()
            ->assertJson(['text' => 'Hello! How can I help?']);

        Http::assertSent(fn ($request) => $request->url() === 'https://openrouter.ai/api/v1/chat/completions'
            && $request->hasHeader('Authorization', 'Bearer test-key')
            && $request['messages'][0]['content'] === 'Hello'
        );
    }

    public function test_chat_requires_a_message(): void
    {
        Http::preventStrayRequests();

        $this->postJson('/chat', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['message']);
    }

    public function test_chat_handles_provider_rate_limit(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://openrouter.ai/api/v1/chat/completions' => Http::response([
                'error' => ['message' => 'Rate limited'],
            ], 429),
        ]);
        config(['services.openrouter.key' => 'test-key']);

        $this->postJson('/chat', ['message' => 'Hello'])
            ->assertStatus(429)
            ->assertJson([
                'error' => 'The AI provider is temporarily rate-limited. Please try again shortly.',
            ]);
    }

    public function test_chat_falls_back_when_a_model_returns_429_or_404(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://openrouter.ai/api/v1/chat/completions' => Http::sequence()
                ->push(['error' => ['message' => 'Rate limited']], 429)
                ->push(['error' => ['message' => 'Model not found']], 404)
                ->push([
                    'choices' => [[
                        'message' => ['content' => 'Fallback reply worked!'],
                    ]],
                ], 200),
        ]);
        config(['services.openrouter.key' => 'test-key']);

        $this->postJson('/chat', ['message' => 'Hello'])
            ->assertOk()
            ->assertJson(['text' => 'Fallback reply worked!']);
    }
}
