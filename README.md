# Obfuscura PHP SDK

[![PHP Version](https://img.shields.io/badge/php-%3E%3D8.0-8892BF.svg)](https://php.net)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

PHP SDK for the [Obfuscura](https://obfuscura.com) REST API. Encode files, manage licenses, and automate deployments programmatically.

## Installation

```bash
composer require obfuscura/php-sdk
```

## Quick Start

```php
use Obfuscura\Sdk\ObfuscuraClient;

$client = new ObfuscuraClient('your-api-key');

// Encode a PHP file
$client->encoder()->encode('src/MyPlugin.php', [
    'string_encryption' => true,
    'control_flow' => true,
], 'dist/MyPlugin.php');

// Encode a ZIP archive
$client->encoder()->encode('dist/my-plugin.zip', [
    'string_encryption' => true,
    'control_flow' => true,
    'dead_code' => true,
], 'dist/my-plugin-encoded.zip');
```

## License Management

```php
// Validate a license
$result = $client->licenses()->validate('OBF-A1B2-C3D4-E5F6-G7H8');
if ($result['valid']) {
    echo 'License is valid, expires: ' . $result['expires_at'];
}

// Activate a license on a domain
$activation = $client->licenses()->activate('OBF-A1B2-C3D4-E5F6-G7H8', 'example.com');
echo "Activations: {$activation['activation_count']}/{$activation['activation_limit']}";

// Deactivate a license
$client->licenses()->deactivate('OBF-A1B2-C3D4-E5F6-G7H8', 'old-domain.com');

// Get license details
$info = $client->licenses()->info('OBF-A1B2-C3D4-E5F6-G7H8');
```

## Encoding API

```php
// Encode with all options
$client->encoder()->encode('src/app.zip', [
    'string_encryption' => true,
    'control_flow' => true,
    'dead_code' => true,
    'license_binding' => true,
], 'dist/app-encoded.zip');

// Get encoder info (limits, supported options)
$info = $client->encoder()->info();

// Download the runtime loader
$client->encoder()->downloadLoader('dist/obfuscura-loader.php');
```

## Audit Reports

```php
// Submit a runtime audit event
$client->audit()->report([
    'license_key' => 'OBF-A1B2-C3D4-E5F6-G7H8',
    'domain' => 'example.com',
    'ip' => '203.0.113.1',
    'event' => 'validation_success',
]);

// Batch submit
$client->audit()->batchReport([
    ['license_key' => 'OBF-...', 'domain' => 'a.com', 'ip' => '...', 'event' => 'loaded'],
    ['license_key' => 'OBF-...', 'domain' => 'b.com', 'ip' => '...', 'event' => 'loaded'],
]);
```

## Error Handling

```php
use Obfuscura\Sdk\Exception\AuthenticationException;
use Obfuscura\Sdk\Exception\ApiException;
use Obfuscura\Sdk\Exception\NetworkException;

try {
    $result = $client->licenses()->validate($key);
} catch (AuthenticationException $e) {
    // Invalid API key (401/403)
} catch (NetworkException $e) {
    // Connection timeout, DNS failure, etc.
} catch (ApiException $e) {
    // Other API errors (422, 500, etc.)
    echo $e->getMessage();
    echo $e->getCode(); // HTTP status code
}
```

## Configuration

```php
$client = new ObfuscuraClient(
    apiKey: 'your-api-key',
    baseUrl: 'https://obfuscura.com/api/v1', // default
    timeout: 30, // seconds, default
);
```

## API Reference

Full API documentation at [obfuscura.com/documentation#api](https://obfuscura.com/documentation#api).

| Endpoint | SDK Method |
|---|---|
| `POST /v1/encode` | `$client->encoder()->encode()` |
| `GET /v1/encode/info` | `$client->encoder()->info()` |
| `GET /v1/encode/loader` | `$client->encoder()->downloadLoader()` |
| `POST /v1/licenses/validate` | `$client->licenses()->validate()` |
| `POST /v1/licenses/activate` | `$client->licenses()->activate()` |
| `POST /v1/licenses/deactivate` | `$client->licenses()->deactivate()` |
| `GET /v1/licenses/info` | `$client->licenses()->info()` |
| `POST /v1/audit/report` | `$client->audit()->report()` |
| `POST /v1/audit/batch` | `$client->audit()->batchReport()` |

## License

MIT — see [LICENSE](LICENSE) for details.
