<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiClient
{
    private $lastStatus = 0;

    public function isConfigured()
    {
        return (bool) config('services.ai.gemini_api_key');
    }

    /**
     * Minta jawaban JSON. Model utama dicoba dulu, lalu model fallback.
     */
    public function generateJson($prompt, $systemInstruction = null)
    {
        if (!$this->isConfigured()) {
            Log::warning('[WA AI] GEMINI_API_KEY belum diisi.');
            return null;
        }

        foreach ($this->models() as $model) {
            $result = $this->attempt($model, $prompt, $systemInstruction);

            if ($result !== null) {
                return $result;
            }

            // kredensial bermasalah: model lain tidak akan menolong
            if (in_array($this->lastStatus, [401, 403])) {
                break;
            }
        }

        return null;
    }

    private function models()
    {
        $models = [];

        foreach ([config('services.ai.gemini_model'), config('services.ai.gemini_fallback_model')] as $candidate) {
            $candidate = trim((string) $candidate);
            if ($candidate !== '' && !in_array($candidate, $models)) {
                $models[] = $candidate;
            }
        }

        return $models;
    }

    /**
     * Kombinasi percobaan: JSON mode + thinking mati, lalu JSON mode saja, lalu teks biasa.
     */
    private function attempt($model, $prompt, $systemInstruction)
    {
        $tries = [
            ['json' => true, 'no_thinking' => true],
            ['json' => true, 'no_thinking' => false],
            ['json' => false, 'no_thinking' => false],
        ];

        foreach ($tries as $try) {
            $result = $this->request($model, $prompt, $systemInstruction, $try['json'], $try['no_thinking']);

            if ($result !== null) {
                return $result;
            }

            if ($this->lastStatus !== 400) {
                return null;
            }
        }

        return null;
    }

    private function request($model, $prompt, $systemInstruction, $jsonMode, $noThinking)
    {
        $baseUrl = rtrim((string) config('services.ai.gemini_base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $url = $baseUrl . '/models/' . $model . ':generateContent?key=' . config('services.ai.gemini_api_key');

        $generationConfig = [
            'temperature' => 0.2,
            'topP' => 0.9,
            'maxOutputTokens' => 900,
        ];

        if ($jsonMode) {
            $generationConfig['responseMimeType'] = 'application/json';
        }

        if ($noThinking) {
            $generationConfig['thinkingConfig'] = ['thinkingBudget' => 0];
        }

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $prompt]],
                ],
            ],
            'generationConfig' => $generationConfig,
        ];

        if ($systemInstruction) {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $systemInstruction]],
            ];
        }

        try {
            $timeout = (int) config('services.ai.gemini_timeout', 45);
            $response = Http::timeout($timeout)->post($url, $payload);
            $this->lastStatus = $response->status();

            if (!$response->successful()) {
                Log::error('[WA AI] ' . $model . ' HTTP ' . $response->status() . ': ' . substr($response->body(), 0, 400));
                return null;
            }

            $json = $response->json();
            $text = data_get($json, 'candidates.0.content.parts.0.text');
            $finish = data_get($json, 'candidates.0.finishReason');

            if (!$text) {
                Log::warning('[WA AI] ' . $model . ' tanpa teks (finishReason=' . $finish . ').');
                return null;
            }

            $text = trim($text);
            $text = preg_replace('/^```(json)?/i', '', $text);
            $text = preg_replace('/```$/', '', $text);
            $text = trim($text);

            $decoded = json_decode($text, true);

            if (!is_array($decoded)) {
                Log::warning('[WA AI] ' . $model . ' JSON tidak valid (finishReason=' . $finish . '): ' . substr($text, 0, 300));
                return null;
            }

            return $decoded;
        } catch (\Exception $e) {
            $this->lastStatus = 0;
            Log::error('[WA AI] ' . $model . ' exception: ' . $this->mask($e->getMessage()));
            return null;
        }
    }

    /**
     * Jangan sampai API key ikut tercatat di log.
     */
    private function mask($message)
    {
        $message = preg_replace('/key=[A-Za-z0-9_\-\.]+/', 'key=***', (string) $message);

        return $message;
    }
}
