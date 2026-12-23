<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateSubscriptionBody, CreateSubscriptionResponse400, CreateSubscriptionResponse401, CreateSubscriptionResponse404,
    CreateSubscriptionResponse422, CreateSubscriptionResponse500, GetSubscriptionsResponse400,
    GetSubscriptionsResponse401, GetSubscriptionsResponse404, GetSubscriptionsResponse422, GetSubscriptionsResponse500,
    ListSubscriptionResponse400, ListSubscriptionResponse401, ListSubscriptionResponse404, ListSubscriptionResponse422,
    ListSubscriptionResponse500, SubscriptionMultiResourceResponse, SubscriptionSingleResourceResponse,
    UpdateSubscriptionsBody, UpdateSubscriptionsResponse400, UpdateSubscriptionsResponse401,
    UpdateSubscriptionsResponse404, UpdateSubscriptionsResponse422, UpdateSubscriptionsResponse500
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
            responses: [200 => SubscriptionMultiResourceResponse::class, 400 => ListSubscriptionResponse400::class, 401 => ListSubscriptionResponse401::class, 404 => ListSubscriptionResponse404::class, 422 => ListSubscriptionResponse422::class, 500 => ListSubscriptionResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateSubscriptionBody|null $body = null,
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
            responses: [201 => SubscriptionSingleResourceResponse::class, 400 => CreateSubscriptionResponse400::class, 401 => CreateSubscriptionResponse401::class, 404 => CreateSubscriptionResponse404::class, 422 => CreateSubscriptionResponse422::class, 500 => CreateSubscriptionResponse500::class],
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
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => GetSubscriptionsResponse400::class, 401 => GetSubscriptionsResponse401::class, 404 => GetSubscriptionsResponse404::class, 422 => GetSubscriptionsResponse422::class, 500 => GetSubscriptionsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySubscriptionId(
        string $subscription_id,
        UpdateSubscriptionsBody|null $body = null,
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
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => UpdateSubscriptionsResponse400::class, 401 => UpdateSubscriptionsResponse401::class, 404 => UpdateSubscriptionsResponse404::class, 422 => UpdateSubscriptionsResponse422::class, 500 => UpdateSubscriptionsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
