# GoCardless SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/gocardless-sdk.svg)](https://packagist.org/packages/sdk-generator/gocardless-sdk)

**GoCardless direct debit, instant bank payments and billing requests as typed PHP.**

Customers, mandates, payments, subscriptions, billing requests, payouts and refunds from the GoCardless OpenAPI document included in this package.

> Unofficial. Not affiliated with, endorsed by or supported by GoCardless. See [NOTICE.md](NOTICE.md).

## Install

Version `0.7.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/gocardless-sdk:^0.7.0"
```

## Quick start

List payouts in the sandbox. Use a sandbox access token and supply the required API version header. Set `GOCARDLESS_ACCESS_TOKEN` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \GoCardlessSDK\Api\PayoutsApi;
use \GoCardlessSDK\Headers\Payouts\Get as PayoutHeaders;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKRuntime\Connector;

$token = getenv('GOCARDLESS_ACCESS_TOKEN') ?: throw new RuntimeException('Set GOCARDLESS_ACCESS_TOKEN.');
$connector = new Connector(
    'https://api-sandbox.gocardless.com',
    http_errors: true,
    security: new Security(['bearerAuth' => new Bearer($token)]),
);

$headers = new PayoutHeaders(['GoCardless-Version' => '2015-07-06']);
$page = PayoutsApi::get(headers: $headers, connector: $connector);
echo count($page->payouts), " payouts on this page\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 139 calls and their signatures.

## Upgrading from 0.6.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/gocardless-sdk/blob/v0.6.0/README.md) covers the earlier release.

- Import resources from `GoCardlessSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\GoCardlessSDK\GoCardlessSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Check the [enum imports](docs/OPERATIONS.md#enum-imports) before updating fields with a fixed set of choices.

The [date of birth example](docs/OPERATIONS.md#operation-example) passes the API version header with a customer DTO. The [contract test](Tests/DateOfBirthContractTest.php) checks HTTP 200 and 201 responses.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

139 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `billing_requests` | 14 |
| `outbound_payments` | 8 |
| `subscriptions` | 7 |
| `blocks` | 6 |
| `instalment_schedules` | 6 |
| `mandates` | 6 |
| `payments` | 6 |
| `customer_bank_accounts` | 5 |
| `customers` | 6 |
| `payer_authorisations` | 5 |
| `billing_request_templates` | 4 |
| `creditor_bank_accounts` | 4 |

…and 32 more areas; the full list is in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## Good to know

- GoCardless also publishes official libraries; this SDK is generated from its contract and is not affiliated with GoCardless.
- For production, use `PayoutsApi::SERVERS[0]['url']` and an access token for that environment.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://docs.gocardless.com/api-reference)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
