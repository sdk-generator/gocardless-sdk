<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetPayoutsResponse400, GetPayoutsResponse401, GetPayoutsResponse404, GetPayoutsResponse422, GetPayoutsResponse500,
    ListPayoutResponse400, ListPayoutResponse401, ListPayoutResponse404, ListPayoutResponse422, ListPayoutResponse500,
    PayoutMultiResourceResponse, PayoutSingleResourceResponse, UpdatePayoutsBody, UpdatePayoutsResponse400,
    UpdatePayoutsResponse401, UpdatePayoutsResponse404, UpdatePayoutsResponse422, UpdatePayoutsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListPayoutQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PayoutsApi extends GoCardlessSDK
{
    public static function get(
        ?ListPayoutQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => PayoutMultiResourceResponse::class, 400 => ListPayoutResponse400::class, 401 => ListPayoutResponse401::class, 404 => ListPayoutResponse404::class, 422 => ListPayoutResponse422::class, 500 => ListPayoutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPayoutId(
        string $payout_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => PayoutSingleResourceResponse::class, 400 => GetPayoutsResponse400::class, 401 => GetPayoutsResponse401::class, 404 => GetPayoutsResponse404::class, 422 => GetPayoutsResponse422::class, 500 => GetPayoutsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPayoutId(
        string $payout_id,
        UpdatePayoutsBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => PayoutSingleResourceResponse::class, 400 => UpdatePayoutsResponse400::class, 401 => UpdatePayoutsResponse401::class, 404 => UpdatePayoutsResponse404::class, 422 => UpdatePayoutsResponse422::class, 500 => UpdatePayoutsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
