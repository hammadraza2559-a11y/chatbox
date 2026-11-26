<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $key = (string) config('services.openrouter.key');

        if ($key === '') {
            return response()->json([
                'error' => 'The OpenRouter API key is not configured.',
            ], 503);
        }

        try {
            $fallbackModels = [
                (string) config('services.openrouter.model'),
                'particle-ai/particle-1:free',
                'recursive/flint-v1.0:free',
                'nvidia/nemotron-3.5-super-vl:free',
                'dots-studio/dots-3-note-preview:free',
                'nvidia/nemotron-3.5-lightning:free',
            ];

            $fallbackModels = array_values(array_unique(array_filter($fallbackModels)));

            foreach ($fallbackModels as $model) {
                $response = Http::acceptJson()
                    ->withToken($key)
                    ->connectTimeout(5)
                    ->timeout(60)
                    ->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => $model,
                        'messages' => [
                            ['role' => 'user', 'content' => $validated['message']],
                        ],
                    ]);

                if ($response->successful()) {
                    break;
                }

                if ($response->status() !== 429) {
                    $response->throw();
                }
            }

            if (! $response->successful()) {
                return response()->json([
                    'error' => 'The AI provider is temporarily rate-limited. Please try again shortly.',
                ], 429);
            }

            $text = $response->json('choices.0.message.content');

            if (! is_string($text) || $text === '') {
                return response()->json([
                    'error' => 'OpenRouter returned an empty response.',
                ], 502);
            }

            return response()->json(['text' => $text]);
        } catch (RequestException $exception) {
            $status = $exception->response->status();

            return response()->json([
                'error' => 'The AI provider could not complete the request.',
            ], $status === 429 ? 429 : 502);
        } catch (ConnectionException) {
            return response()->json([
                'error' => 'Could not connect to the AI provider. Please try again.',
            ], 502);
        }
    }
}
