<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{WebhookMultiResourceResponse, WebhookSingleResourceResponse};
use \GoCardlessSDK\DTOs\Webhooks\ByWebhookId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Webhooks\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\Webhooks\Get as WebhooksGet;
use \GoCardlessSDK\Headers\Webhooks\ByWebhookId\Get as ByWebhookIdGet;
use \GoCardlessSDK\Query\Webhooks\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class WebhooksApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        WebhooksGet $headers = new WebhooksGet(),
        ?Connector $connector = null,
    ): WebhookMultiResourceResponse {
        /** @var WebhookMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/webhooks',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => WebhookMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByWebhookId(
        string $webhook_id,
        ByWebhookIdGet $headers = new ByWebhookIdGet(),
        ?Connector $connector = null,
    ): WebhookSingleResourceResponse {
        /** @var WebhookSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/webhooks/{webhook_id}',
            path: new UriParams(['webhook_id' => $webhook_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => WebhookSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
