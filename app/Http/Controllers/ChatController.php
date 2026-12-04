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

        $key = trim((string) config('services.openrouter.key'));

        if ($key === '') {
            return response()->json([
                'error' => 'The OpenRouter API key is not configured.',
            ], 503);
        }

        if (preg_match('/\s/', $key)) {
            return response()->json([
                'error' => 'The OpenRouter API key contains invalid whitespace. Check the environment variable.',
            ], 503);
        }

        try {
            $fallbackModels = [
                (string) config('services.openrouter.model'),
                'openrouter/free',
                'nvidia/nemotron-3.5-super-vl:free',
                'nvidia/nemotron-3.5-lightning:free',
                'recursive/flint-v1.1:free',
            ];

            $fallbackModels = array_values(array_unique(array_filter($fallbackModels)));
            $response = null;

            foreach ($fallbackModels as $model) {
                $response = Http::acceptJson()
                    ->withToken($key)
                    ->connectTimeout(5)
                    ->timeout(25)
                    ->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => $model,
                        'messages' => [
                            ['role' => 'user', 'content' => $validated['message']],
                        ],
                    ]);

                if ($response->successful()) {
                    break;
                }

                if (! in_array($response->status(), [404, 429, 502, 503], true)) {
                    $response->throw();
                }
            }

            if ($response === null || ! $response->successful()) {
                $status = $response?->status();

                return response()->json([
                    'error' => $status === 429
                        ? 'The AI provider is temporarily rate-limited. Please try again shortly.'
                        : 'The AI provider could not complete the request.',
                ], $status === 429 ? 429 : 502);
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
