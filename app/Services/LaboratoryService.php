<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

readonly class LaboratoryService
{
    public function __construct(
        private string $baseUrl,
        private string $region,
        private string $apiKey
    ) {
    }

    /**
     * Create laboratory instance
     *
     * @throws Exception
     */
    public function create(string $username, string $challenge): array
    {
        $response = Http::timeout(120)
            ->withHeaders(['x-api-key' => $this->apiKey, 'Content-Type' => 'application/json'])
            ->post($this->baseUrl.'/create', [
                'Region' => $this->region,
                'Username' => $username,
                'ChallengeId' => $challenge,
            ]);

        if (!$response->ok()) {
            Log::channel('laboratory')->error('Unable to create laboratory instance', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body(),
            ]);

            throw new Exception('Unable to create laboratory instance');
        }

        return $response->json();
    }

    /**
     * Delete laboratory instance
     *
     * @throws Exception
     */
    public function delete(string $stackName): bool
    {
        $response = Http::timeout(120)
            ->withHeaders(['x-api-key' => $this->apiKey, 'Content-Type' => 'application/json'])
            ->post($this->baseUrl.'/delete', [
                'Region' => $this->region,
                'stackName' => $stackName,
            ]);

        if (!$response->ok()) {
            Log::channel('laboratory')->error('Unable to delete laboratory instance', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body(),
            ]);

            throw new Exception('Unable to delete laboratory instance');
        }

        return $response->ok();
    }

    /**
     * Redeploy laboratory instance
     *
     * @throws Exception
     */
    public function redeploy(string $username, string $challenge, string $stackName): array
    {
        $response = Http::timeout(120)
            ->withHeaders(['x-api-key' => $this->apiKey, 'Content-Type' => 'application/json'])
            ->post($this->baseUrl.'/redeploy', [
                'Region' => $this->region,
                'Username' => $username,
                'ChallengeId' => $challenge,
                'stackName' => $stackName,
            ]);

        if (!$response->ok()) {
            Log::channel('laboratory')->error('Unable to re-deploy laboratory instance', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body(),
            ]);

            throw new Exception('Unable to re-deploy laboratory instance');
        }

        return $response->json();
    }

    /**
     * Get running laboratory instances
     *
     * @throws Exception
     */
    public function getRunning(): array
    {
        $response = Http::timeout(120)
            ->withHeaders(['x-api-key' => $this->apiKey, 'Content-Type' => 'application/json'])
            ->post($this->baseUrl.'/status/running');

        if (!$response->ok()) {
            Log::channel('laboratory')->error('Error retrieving running laboratory instances', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body(),
            ]);

            throw new Exception('Error retrieving running laboratory instances');
        }

        return $response->json()['RunningStacks'];
    }
}
