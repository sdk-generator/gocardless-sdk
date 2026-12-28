<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\Subscriptions\BySubscriptionId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\SubscriptionSingleResourceResponse;
use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Actions\Cancel\Post;
use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Actions\Cancel\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\Subscriptions\BySubscriptionId\Actions\Cancel\Post as CancelPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CancelApi extends GoCardlessSDK
{
    public static function postBySubscriptionId(
        string $subscription_id,
        Post|null $body = null,
        CancelPost $headers = new CancelPost(),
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
            responses: [200 => SubscriptionSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
