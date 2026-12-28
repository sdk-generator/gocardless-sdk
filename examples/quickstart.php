<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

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
