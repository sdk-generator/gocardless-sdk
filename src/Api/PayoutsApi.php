<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{PayoutMultiResourceResponse, PayoutSingleResourceResponse};
use \GoCardlessSDK\DTOs\Payouts\ByPayoutId\Put;
use \GoCardlessSDK\DTOs\Payouts\ByPayoutId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Payouts\ByPayoutId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\Payouts\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\Payouts\Get as PayoutsGet;
use \GoCardlessSDK\Headers\Payouts\ByPayoutId\{Get as ByPayoutIdGet, Put as ByPayoutIdPut};
use \GoCardlessSDK\Query\Payouts\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PayoutsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        PayoutsGet $headers = new PayoutsGet(),
        ?Connector $connector = null,
    ): PayoutMultiResourceResponse {
        /** @var PayoutMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payouts',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayoutMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPayoutId(
        string $payout_id,
        ByPayoutIdGet $headers = new ByPayoutIdGet(),
        ?Connector $connector = null,
    ): PayoutSingleResourceResponse {
        /** @var PayoutSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payouts/{payout_id}',
            path: new UriParams(['payout_id' => $payout_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayoutSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPayoutId(
        string $payout_id,
        Put|null $body = null,
        ByPayoutIdPut $headers = new ByPayoutIdPut(),
        ?Connector $connector = null,
    ): PayoutSingleResourceResponse {
        /** @var PayoutSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/payouts/{payout_id}',
            path: new UriParams(['payout_id' => $payout_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayoutSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
