<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use GoCardlessSDK\Configuration;
use GoCardlessSDK\GoCardlessAPISDK;
use GoCardlessSDK\Headers\Payouts\Get as PayoutsHeaders;
use GoCardlessSDK\Params\Query\Payouts\Get as PayoutsQuery;
use GoCardlessSDK\Payouts;
use SDKGenerator\Runtime\Security\SecurityCredentials;

$configuration = new Configuration();
$configuration->securityCredentials = new SecurityCredentials(['bearerAuth' => getenv('GOCARDLESS_ACCESS_TOKEN') ?: '']);
GoCardlessAPISDK::configure($configuration);

// `GoCardless-Version` is a required header of every call.
$payouts = Payouts::get(headers: new PayoutsHeaders(GoCardlessVersion: '2015-07-06'), query: new PayoutsQuery(limit: 25));

echo json_encode($payouts), "\n";
