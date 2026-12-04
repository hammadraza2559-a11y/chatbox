<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatImageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $key = trim((string) config('services.openrouter.key'));

        if ($key === '') {
            return response()->json(['error' => 'The OpenRouter API key is not configured.'], 503);
        }

        $image = $request->file('image');
        $base64 = base64_encode($image->get());
        $mime = $image->getMimeType() ?: 'application/octet-stream';

        if (preg_match('/\s/', $key)) {
            return response()->json([
                'error' => 'The OpenRouter API key contains invalid whitespace. Check the environment variable.',
            ], 503);
        }

        try {
            $fallbackModels = [
                'nvidia/nemotron-3.5-super-vl:free',
                'openrouter/free',
                'google/gemma-4-31b-it:free',
                'google/gemma-4-26b-a4b-it:free',
            ];
            $response = null;

            foreach ($fallbackModels as $model) {
                $response = Http::acceptJson()
                    ->withToken($key)
                    ->connectTimeout(5)
                    ->timeout(25)
                    ->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => $model,
                        'messages' => [[
                            'role' => 'user',
                            'content' => [
                                ['type' => 'text', 'text' => $validated['message']],
                                ['type' => 'image_url', 'image_url' => ['url' => "data:{$mime};base64,{$base64}"]],
                            ],
                        ]],
                    ]);

                if ($response->successful()) {
                    break;
                }

                if (! in_array($response->status(), [400, 404, 422, 429, 502, 503], true)) {
                    $response->throw();
                }
            }

            if ($response === null || ! $response->successful()) {
                $status = $response?->status();

                return response()->json([
                    'error' => $status === 429
                        ? 'The AI provider is temporarily rate-limited or unavailable. Please try again shortly.'
                        : 'The AI provider could not analyze the image.',
                ], $status === 429 ? 429 : 502);
            }

            $text = $response->json('choices.0.message.content');

            if (! is_string($text) || $text === '') {
                return response()->json(['error' => 'OpenRouter returned an empty response.'], 502);
            }

            return response()->json(['text' => $text]);
        } catch (RequestException $exception) {
            $status = $exception->response->status();

            return response()->json([
                'error' => $status === 429
                    ? 'The AI provider is temporarily rate-limited. Please try again shortly.'
                    : 'The AI provider could not analyze the image.',
            ], $status === 429 ? 429 : 502);
        } catch (ConnectionException) {
            return response()->json(['error' => 'Could not connect to the AI provider. Please try again.'], 502);
        }
    }
}
