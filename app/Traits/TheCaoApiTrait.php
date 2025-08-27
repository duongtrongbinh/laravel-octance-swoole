<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Exception;

trait TheCaoApiTrait
{
    /**
     * Call AI API with prepared multipart data
     *
     * @param string $endpoint API endpoint (can be relative path)
     * @param array $multipartData Multipart form data
     * @param array $options Options (retries, headers, etc.) - no timeout limit
     * @return array Response data with status and headers
     * @throws Exception
     */
    public function callAiApi(string $endpoint, array $multipartData, array $options = []): array
    {
        if (!filter_var($endpoint, FILTER_VALIDATE_URL)) {
            $baseUrl = config('services.ai_api.base_url');
            $endpoint = rtrim($baseUrl, '/') . '/' . ltrim($endpoint, '/');
        }

        return $this->executeHttpRequest($endpoint, $multipartData, $options);
    }

    /**
     * Execute HTTP request with multipart data
     *
     * @param string $endpoint
     * @param array $multipartData
     * @param array $options
     * @return array
     * @throws Exception
     */
    protected function executeHttpRequest(string $endpoint, array $multipartData, array $options): array
    {
        $maxRetries = $options['retries'] ?? config('services.ai_api.max_retries');
        $headers = $options['headers'] ?? [];

        $attempt = 0;
        $lastException = null;

        while ($attempt < $maxRetries) {
            try {
                $httpClient = Http::timeout(config('services.ai_api.timeout'));
                if (!empty($headers)) {
                    $httpClient->withHeaders($headers);
                }

                $response = $httpClient->attach($multipartData)->post($endpoint);

                return [
                    'success' => $response->successful(),
                    'json' => $response->json()
                ];

            } catch (Exception $e) {
                $lastException = $e;
                $attempt++;

                if ($attempt < $maxRetries) {
                    sleep(pow(2, $attempt - 1));
                    Log::warning("AI API call attempt {$attempt} failed, retrying...", [
                        'error' => $e->getMessage(),
                        'endpoint' => $endpoint
                    ]);
                }
            }
        }

        throw new Exception("AI API call failed after {$maxRetries} attempts. Last error: " . $lastException->getMessage());
    }
}
