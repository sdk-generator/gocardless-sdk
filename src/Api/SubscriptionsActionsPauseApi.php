<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    PauseSubscriptionBody, PauseSubscriptionResponse400, PauseSubscriptionResponse401, PauseSubscriptionResponse404,
    PauseSubscriptionResponse422, PauseSubscriptionResponse500, SubscriptionSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubscriptionsActionsPauseApi extends GoCardlessSDK
{
    public static function postBySubscriptionId(
        string $subscription_id,
        PauseSubscriptionBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): SubscriptionSingleResourceResponse {
        /** @var SubscriptionSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/subscriptions/{subscription_id}/actions/pause',
            path: new UriParams(['subscription_id' => $subscription_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => PauseSubscriptionResponse400::class, 401 => PauseSubscriptionResponse401::class, 404 => PauseSubscriptionResponse404::class, 422 => PauseSubscriptionResponse422::class, 500 => PauseSubscriptionResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
