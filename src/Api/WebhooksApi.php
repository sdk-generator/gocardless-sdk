<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetWebhooksResponse400, GetWebhooksResponse401, GetWebhooksResponse404, GetWebhooksResponse422,
    GetWebhooksResponse500, ListWebhookResponse400, ListWebhookResponse401, ListWebhookResponse404,
    ListWebhookResponse422, ListWebhookResponse500, WebhookMultiResourceResponse, WebhookSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListWebhookQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class WebhooksApi extends GoCardlessSDK
{
    public static function get(
        ?ListWebhookQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => WebhookMultiResourceResponse::class, 400 => ListWebhookResponse400::class, 401 => ListWebhookResponse401::class, 404 => ListWebhookResponse404::class, 422 => ListWebhookResponse422::class, 500 => ListWebhookResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByWebhookId(
        string $webhook_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => WebhookSingleResourceResponse::class, 400 => GetWebhooksResponse400::class, 401 => GetWebhooksResponse401::class, 404 => GetWebhooksResponse404::class, 422 => GetWebhooksResponse422::class, 500 => GetWebhooksResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
