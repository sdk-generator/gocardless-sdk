<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CancelSubscriptionBody, CancelSubscriptionResponse400, CancelSubscriptionResponse401, CancelSubscriptionResponse404,
    CancelSubscriptionResponse422, CancelSubscriptionResponse500, SubscriptionSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubscriptionsActionsCancelApi extends GoCardlessSDK
{
    public static function postBySubscriptionId(
        string $subscription_id,
        CancelSubscriptionBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): SubscriptionSingleResourceResponse {
        /** @var SubscriptionSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/subscriptions/{subscription_id}/actions/cancel',
            path: new UriParams(['subscription_id' => $subscription_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => CancelSubscriptionResponse400::class, 401 => CancelSubscriptionResponse401::class, 404 => CancelSubscriptionResponse404::class, 422 => CancelSubscriptionResponse422::class, 500 => CancelSubscriptionResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
