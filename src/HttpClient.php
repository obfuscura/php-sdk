<?php

declare(strict_types=1);

namespace Obfuscura\Sdk;

use Obfuscura\Sdk\Exception\ApiException;
use Obfuscura\Sdk\Exception\AuthenticationException;
use Obfuscura\Sdk\Exception\NetworkException;

/**
 * Low-level HTTP client for Obfuscura API requests.
 */
class HttpClient
{
    private string $apiKey;
    private string $baseUrl;
    private int $timeout;

    public function __construct(string $apiKey, string $baseUrl, int $timeout)
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = $timeout;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     * @throws ApiException|AuthenticationException|NetworkException
     */
    public function post(string $endpoint, array $data = []): array
    {
        return $this->request('POST', $endpoint, ['json' => $data]);
    }

    /**
     * @param array<string, string> $query
     * @return array<string, mixed>
     * @throws ApiException|AuthenticationException|NetworkException
     */
    public function get(string $endpoint, array $query = []): array
    {
        return $this->request('GET', $endpoint, ['query' => $query]);
    }

    /**
     * Upload a file to the API and return the response body as a string.
     *
     * @param array<string, string> $fields
     * @throws ApiException|AuthenticationException|NetworkException
     */
    public function upload(string $endpoint, string $filePath, array $fields = []): string
    {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

        $ch = curl_init();
        if ($ch === false) {
            throw new NetworkException('Failed to initialize cURL.');
        }

        $postFields = $fields;
        $postFields['file'] = new \CURLFile($filePath);

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => max($this->timeout, 120),
            CURLOPT_HTTPHEADER => [
                'Accept: application/octet-stream',
                'X-Api-Key: ' . $this->apiKey,
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new NetworkException('cURL error: ' . $error);
        }

        $this->checkStatusCode((int) $httpCode, (string) $response);

        return (string) $response;
    }

    /**
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    private function request(string $method, string $endpoint, array $options = []): array
    {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

        if ($method === 'GET' && !empty($options['query'])) {
            $url .= '?' . http_build_query($options['query']);
        }

        $ch = curl_init();
        if ($ch === false) {
            throw new NetworkException('Failed to initialize cURL.');
        }

        $headers = [
            'Accept: application/json',
            'X-Api-Key: ' . $this->apiKey,
        ];

        $curlOpts = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ];

        if ($method === 'POST') {
            $curlOpts[CURLOPT_POST] = true;
            $headers[] = 'Content-Type: application/json';

            $body = json_encode($options['json'] ?? []);
            if ($body !== false) {
                $curlOpts[CURLOPT_POSTFIELDS] = $body;
            }
        }

        $curlOpts[CURLOPT_HTTPHEADER] = $headers;
        curl_setopt_array($ch, $curlOpts);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new NetworkException('cURL error: ' . $error);
        }

        $responseStr = (string) $response;
        $this->checkStatusCode((int) $httpCode, $responseStr);

        $decoded = json_decode($responseStr, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function checkStatusCode(int $httpCode, string $responseBody): void
    {
        if ($httpCode >= 200 && $httpCode < 300) {
            return;
        }

        $decoded = json_decode($responseBody, true);
        $message = is_array($decoded) ? ($decoded['message'] ?? 'Unknown error') : 'Unknown error';

        if ($httpCode === 401 || $httpCode === 403) {
            throw new AuthenticationException((string) $message, $httpCode);
        }

        throw new ApiException((string) $message, $httpCode);
    }
}
