<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

readonly class JudgeService
{
    public function __construct(
        private string $host,
        private ?string $apiKey,
        private int $defaultLanguage
    ) {
    }

    public function checkSubmission(string $sourceCode, string $stdIn, ?int $language = null): bool
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'X-RapidAPI-Host' => $this->host,
            'X-RapidAPI-Key' => $this->apiKey,
        ])->post('https://'.$this->host.'/submissions/?base64_encoded=true&wait=true', [
            'source_code' => base64_encode($sourceCode),
            'language_id' => $language ?? $this->defaultLanguage,
            'stdin' => base64_encode($stdIn),
            //            "expected_output" => base64_encode($question->answer[0]['result']),
        ]);

        if (!$response->successful()) {
            Log::channel('judge')->error('Judge validation failed', [
                'request' => [
                    'source_code' => base64_encode($sourceCode),
                    'language_id' => $language ?? $this->defaultLanguage,
                    'stdin' => base64_encode($stdIn),
                ],
                'response' => [
                    'headers' => $response->headers(),
                    'body' => $response->body(),
                ],
            ]);

            throw new Exception(__('Judge validation failed'));
        }

        $result = $response->json('status.description');

        if ($result !== 'Accepted') {
            throw new Exception(__($result));
        }

        return true;
    }
}
