<?php

declare(strict_types=1);

namespace Obfuscura\Sdk;

use Obfuscura\Sdk\Resource\EncoderResource;
use Obfuscura\Sdk\Resource\LicenseResource;
use Obfuscura\Sdk\Resource\AuditResource;

/**
 * Main client for the Obfuscura REST API.
 *
 * Usage:
 *   $client = new ObfuscuraClient('your-api-key');
 *   $result = $client->licenses()->validate('OBF-XXXX-XXXX-XXXX-XXXX');
 */
class ObfuscuraClient
{
    private HttpClient $http;

    public function __construct(
        string $apiKey,
        string $baseUrl = 'https://obfuscura.com/api/v1',
        int $timeout = 30,
    ) {
        $this->http = new HttpClient($apiKey, $baseUrl, $timeout);
    }

    /**
     * Encoding API — encode PHP files and download loaders.
     */
    public function encoder(): EncoderResource
    {
        return new EncoderResource($this->http);
    }

    /**
     * License API — validate, activate, and deactivate licenses.
     */
    public function licenses(): LicenseResource
    {
        return new LicenseResource($this->http);
    }

    /**
     * Audit API — submit runtime audit reports.
     */
    public function audit(): AuditResource
    {
        return new AuditResource($this->http);
    }
}
