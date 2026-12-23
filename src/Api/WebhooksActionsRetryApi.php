<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\WebhookSingleResourceResponse;
use \GoCardlessSDK\DTOs\Webhooks\ByWebhookId\Actions\Retry\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class WebhooksActionsRetryApi extends GoCardlessSDK
{
    public static function postByWebhookId(
        string $webhook_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): WebhookSingleResourceResponse {
        /** @var WebhookSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/webhooks/{webhook_id}/actions/retry',
            path: new UriParams(['webhook_id' => $webhook_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => WebhookSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
