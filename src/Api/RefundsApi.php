<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateRefundBody, CreateRefundResponse400, CreateRefundResponse401, CreateRefundResponse404,
    CreateRefundResponse422, CreateRefundResponse500, GetRefundsResponse400, GetRefundsResponse401,
    GetRefundsResponse404, GetRefundsResponse422, GetRefundsResponse500, ListRefundResponse400, ListRefundResponse401,
    ListRefundResponse404, ListRefundResponse422, ListRefundResponse500, RefundMultiResourceResponse,
    RefundSingleResourceResponse, UpdateRefundsBody, UpdateRefundsResponse400, UpdateRefundsResponse401,
    UpdateRefundsResponse404, UpdateRefundsResponse422, UpdateRefundsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListRefundQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RefundsApi extends GoCardlessSDK
{
    public static function get(
        ?ListRefundQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): RefundMultiResourceResponse {
        /** @var RefundMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/refunds',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => RefundMultiResourceResponse::class, 400 => ListRefundResponse400::class, 401 => ListRefundResponse401::class, 404 => ListRefundResponse404::class, 422 => ListRefundResponse422::class, 500 => ListRefundResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateRefundBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): RefundSingleResourceResponse {
        /** @var RefundSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/refunds',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => RefundSingleResourceResponse::class, 400 => CreateRefundResponse400::class, 401 => CreateRefundResponse401::class, 404 => CreateRefundResponse404::class, 422 => CreateRefundResponse422::class, 500 => CreateRefundResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByRefundId(
        string $refund_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): RefundSingleResourceResponse {
        /** @var RefundSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/refunds/{refund_id}',
            path: new UriParams(['refund_id' => $refund_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => RefundSingleResourceResponse::class, 400 => GetRefundsResponse400::class, 401 => GetRefundsResponse401::class, 404 => GetRefundsResponse404::class, 422 => GetRefundsResponse422::class, 500 => GetRefundsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByRefundId(
        string $refund_id,
        UpdateRefundsBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): RefundSingleResourceResponse {
        /** @var RefundSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/refunds/{refund_id}',
            path: new UriParams(['refund_id' => $refund_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => RefundSingleResourceResponse::class, 400 => UpdateRefundsResponse400::class, 401 => UpdateRefundsResponse401::class, 404 => UpdateRefundsResponse404::class, 422 => UpdateRefundsResponse422::class, 500 => UpdateRefundsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
