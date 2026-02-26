<?php

declare(strict_types=1);

namespace Obfuscura\Sdk\Resource;

use Obfuscura\Sdk\HttpClient;

/**
 * Encoding API resource.
 *
 * Encode PHP files and download the runtime loader.
 */
class EncoderResource
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * Encode a PHP file or ZIP archive.
     *
     * @param string $filePath Path to the .php file or .zip archive
     * @param array{string_encryption?: bool, control_flow?: bool, dead_code?: bool, license_binding?: bool} $options
     * @param string $outputPath Where to save the encoded file
     * @throws \Obfuscura\Sdk\Exception\ApiException
     */
    public function encode(string $filePath, array $options = [], string $outputPath = ''): string
    {
        $fields = [];
        foreach ($options as $key => $value) {
            $fields['options[' . $key . ']'] = $value ? 'true' : 'false';
        }

        $result = $this->http->upload('encode', $filePath, $fields);

        if ($outputPath !== '') {
            file_put_contents($outputPath, $result);
        }

        return $result;
    }

    /**
     * Get encoding info (supported options, limits, etc.).
     *
     * @return array<string, mixed>
     */
    public function info(): array
    {
        return $this->http->get('encode/info');
    }

    /**
     * Download the runtime loader for your project.
     *
     * @param string $outputPath Where to save the loader file
     */
    public function downloadLoader(string $outputPath): string
    {
        $result = $this->http->upload('encode/loader', '', []);

        if ($outputPath !== '') {
            file_put_contents($outputPath, $result);
        }

        return $result;
    }
}
