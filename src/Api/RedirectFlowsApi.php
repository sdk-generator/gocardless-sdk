<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\RedirectFlowSingleResourceResponse;
use \GoCardlessSDK\DTOs\RedirectFlows\Post;
use \GoCardlessSDK\DTOs\RedirectFlows\ByRedirectFlowId\Get\{
    Response400 as Response4002, Response401 as Response4012, Response404 as Response4042, Response422 as Response4222,
    Response500 as Response5002
};
use \GoCardlessSDK\DTOs\RedirectFlows\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RedirectFlowsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => RedirectFlowSingleResourceResponse::class, 400 => Response4002::class, 401 => Response4012::class, 404 => Response4042::class, 422 => Response4222::class, 500 => Response5002::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
