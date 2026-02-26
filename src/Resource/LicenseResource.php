<?php

declare(strict_types=1);

namespace Obfuscura\Sdk\Resource;

use Obfuscura\Sdk\HttpClient;

/**
 * License API resource.
 *
 * Validate, activate, deactivate, and inspect licenses.
 */
class LicenseResource
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * Validate a license key.
     *
     * @param string $licenseKey The license key (OBF-XXXX-XXXX-XXXX-XXXX)
     * @param string|null $domain Optional domain to validate against
     * @return array{valid: bool, expires_at: string|null, features: string[], domains: string[]}
     */
    public function validate(string $licenseKey, ?string $domain = null): array
    {
        $data = ['license_key' => $licenseKey];

        if ($domain !== null) {
            $data['domain'] = $domain;
        }

        return $this->http->post('licenses/validate', $data);
    }

    /**
     * Activate a license on a domain.
     *
     * @return array{activated: bool, activation_count: int, activation_limit: int}
     */
    public function activate(string $licenseKey, string $domain): array
    {
        return $this->http->post('licenses/activate', [
            'license_key' => $licenseKey,
            'domain' => $domain,
        ]);
    }

    /**
     * Deactivate a license from a domain.
     *
     * @return array{deactivated: bool, activation_count: int}
     */
    public function deactivate(string $licenseKey, string $domain): array
    {
        return $this->http->post('licenses/deactivate', [
            'license_key' => $licenseKey,
            'domain' => $domain,
        ]);
    }

    /**
     * Get detailed license information.
     *
     * @return array{license_key: string, status: string, expires_at: string|null, features: string[], domains: string[], activation_count: int, activation_limit: int}
     */
    public function info(string $licenseKey): array
    {
        return $this->http->get('licenses/info', [
            'license_key' => $licenseKey,
        ]);
    }
}
