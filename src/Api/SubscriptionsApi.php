<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{SubscriptionMultiResourceResponse, SubscriptionSingleResourceResponse};
use \GoCardlessSDK\DTOs\Subscriptions\Post;
use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Put;
use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Get\{
    Response400 as Response4003, Response401 as Response4013, Response404 as Response4043, Response422 as Response4223,
    Response500 as Response5003
};
use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Put\{
    Response400 as Response4004, Response401 as Response4014, Response404 as Response4044, Response422 as Response4224,
    Response500 as Response5004
};
use \GoCardlessSDK\DTOs\Subscriptions\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\Subscriptions\Post\{
    Response400 as Response4002, Response401 as Response4012, Response404 as Response4042, Response422 as Response4222,
    Response500 as Response5002
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListSubscriptionQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubscriptionsApi extends GoCardlessSDK
{
    public static function get(
        ?ListSubscriptionQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [201 => SubscriptionSingleResourceResponse::class, 400 => Response4002::class, 401 => Response4012::class, 404 => Response4042::class, 422 => Response4222::class, 500 => Response5002::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySubscriptionId(
        string $subscription_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => Response4003::class, 401 => Response4013::class, 404 => Response4043::class, 422 => Response4223::class, 500 => Response5003::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySubscriptionId(
        string $subscription_id,
        Put|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => Response4004::class, 401 => Response4014::class, 404 => Response4044::class, 422 => Response4224::class, 500 => Response5004::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
