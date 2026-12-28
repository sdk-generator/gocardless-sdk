<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{SubscriptionMultiResourceResponse, SubscriptionSingleResourceResponse};
use \GoCardlessSDK\DTOs\Subscriptions\Post;
use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Put;
use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\Subscriptions\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\Subscriptions\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\Subscriptions\{Get as SubscriptionsGet, Post as SubscriptionsPost};
use \GoCardlessSDK\Headers\Subscriptions\BySubscriptionId\{Get as BySubscriptionIdGet, Put as BySubscriptionIdPut};
use \GoCardlessSDK\Query\Subscriptions\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubscriptionsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        SubscriptionsGet $headers = new SubscriptionsGet(),
        ?Connector $connector = null,
    ): SubscriptionMultiResourceResponse {
        /** @var SubscriptionMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        SubscriptionsPost $headers = new SubscriptionsPost(),
        ?Connector $connector = null,
    ): SubscriptionSingleResourceResponse {
        /** @var SubscriptionSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/subscriptions',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => SubscriptionSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySubscriptionId(
        string $subscription_id,
        BySubscriptionIdGet $headers = new BySubscriptionIdGet(),
        ?Connector $connector = null,
    ): SubscriptionSingleResourceResponse {
        /** @var SubscriptionSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/subscriptions/{subscription_id}',
            path: new UriParams(['subscription_id' => $subscription_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySubscriptionId(
        string $subscription_id,
        Put|null $body = null,
        BySubscriptionIdPut $headers = new BySubscriptionIdPut(),
        ?Connector $connector = null,
    ): SubscriptionSingleResourceResponse {
        /** @var SubscriptionSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/subscriptions/{subscription_id}',
            path: new UriParams(['subscription_id' => $subscription_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
