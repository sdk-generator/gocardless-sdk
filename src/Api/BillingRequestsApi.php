<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{BillingRequestMultiResourceResponse, BillingRequestSingleResourceResponse};
use \GoCardlessSDK\DTOs\BillingRequests\Post;
use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\BillingRequests\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\BillingRequests\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\BillingRequests\{Get as BillingRequestsGet, Post as BillingRequestsPost};
use \GoCardlessSDK\Headers\BillingRequests\ByBillingRequestId\Get as ByBillingRequestIdGet;
use \GoCardlessSDK\Query\BillingRequests\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        BillingRequestsGet $headers = new BillingRequestsGet(),
        ?Connector $connector = null,
    ): BillingRequestMultiResourceResponse {
        /** @var BillingRequestMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/billing_requests',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        BillingRequestsPost $headers = new BillingRequestsPost(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BillingRequestSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBillingRequestId(
        string $billing_request_id,
        ByBillingRequestIdGet $headers = new ByBillingRequestIdGet(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/billing_requests/{billing_request_id}',
            path: new UriParams(['billing_request_id' => $billing_request_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
