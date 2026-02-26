<?php

declare(strict_types=1);

namespace Obfuscura\Sdk\Resource;

use Obfuscura\Sdk\HttpClient;

/**
 * Audit API resource.
 *
 * Submit runtime audit reports from the standalone loader.
 */
class AuditResource
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * Submit a single audit report.
     *
     * @param array{license_key: string, domain: string, ip: string, event: string, metadata?: array<string, mixed>} $report
     * @return array<string, mixed>
     */
    public function report(array $report): array
    {
        return $this->http->post('audit/report', $report);
    }

    /**
     * Submit multiple audit reports in a single request.
     *
     * @param array<int, array{license_key: string, domain: string, ip: string, event: string, metadata?: array<string, mixed>}> $reports
     * @return array<string, mixed>
     */
    public function batchReport(array $reports): array
    {
        return $this->http->post('audit/batch', ['reports' => $reports]);
    }
}
