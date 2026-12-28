<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\RedirectFlowSingleResourceResponse;
use \GoCardlessSDK\DTOs\RedirectFlows\Post;
use \GoCardlessSDK\DTOs\RedirectFlows\ByRedirectFlowId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\RedirectFlows\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\RedirectFlows\Post as RedirectFlowsPost;
use \GoCardlessSDK\Headers\RedirectFlows\ByRedirectFlowId\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RedirectFlowsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        RedirectFlowsPost $headers = new RedirectFlowsPost(),
        ?Connector $connector = null,
    ): RedirectFlowSingleResourceResponse {
        /** @var RedirectFlowSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/redirect_flows',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => RedirectFlowSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByRedirectFlowId(
        string $redirect_flow_id,
        Get $headers = new Get(),
        ?Connector $connector = null,
    ): RedirectFlowSingleResourceResponse {
        /** @var RedirectFlowSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/redirect_flows/{redirect_flow_id}',
            path: new UriParams(['redirect_flow_id' => $redirect_flow_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => RedirectFlowSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
