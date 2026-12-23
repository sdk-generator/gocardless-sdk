<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    ResumeSubscriptionBody, ResumeSubscriptionResponse400, ResumeSubscriptionResponse401, ResumeSubscriptionResponse404,
    ResumeSubscriptionResponse422, ResumeSubscriptionResponse500, SubscriptionSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubscriptionsActionsResumeApi extends GoCardlessSDK
{
    public static function postBySubscriptionId(
        string $subscription_id,
        ResumeSubscriptionBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): SubscriptionSingleResourceResponse {
        /** @var SubscriptionSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/subscriptions/{subscription_id}/actions/resume',
            path: new UriParams(['subscription_id' => $subscription_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => ResumeSubscriptionResponse400::class, 401 => ResumeSubscriptionResponse401::class, 404 => ResumeSubscriptionResponse404::class, 422 => ResumeSubscriptionResponse422::class, 500 => ResumeSubscriptionResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
