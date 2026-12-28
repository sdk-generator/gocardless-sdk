<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{RefundMultiResourceResponse, RefundSingleResourceResponse};
use \GoCardlessSDK\DTOs\Refunds\Post;
use \GoCardlessSDK\DTOs\Refunds\ByRefundId\Put;
use \GoCardlessSDK\DTOs\Refunds\ByRefundId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Refunds\ByRefundId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\Refunds\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\Refunds\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\Refunds\{Get as RefundsGet, Post as RefundsPost};
use \GoCardlessSDK\Headers\Refunds\ByRefundId\{Get as ByRefundIdGet, Put as ByRefundIdPut};
use \GoCardlessSDK\Query\Refunds\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RefundsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        RefundsGet $headers = new RefundsGet(),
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
            responses: [200 => RefundMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        RefundsPost $headers = new RefundsPost(),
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
            responses: [201 => RefundSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByRefundId(
        string $refund_id,
        ByRefundIdGet $headers = new ByRefundIdGet(),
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
            responses: [200 => RefundSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByRefundId(
        string $refund_id,
        Put|null $body = null,
        ByRefundIdPut $headers = new ByRefundIdPut(),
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
            responses: [200 => RefundSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
