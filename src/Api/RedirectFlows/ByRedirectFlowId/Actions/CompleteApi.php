<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\RedirectFlows\ByRedirectFlowId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\RedirectFlowSingleResourceResponse;
use \GoCardlessSDK\DTOs\RedirectFlows\ByRedirectFlowId\Actions\Complete\Post;
use \GoCardlessSDK\DTOs\RedirectFlows\ByRedirectFlowId\Actions\Complete\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\RedirectFlows\ByRedirectFlowId\Actions\Complete\Post as CompletePost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CompleteApi extends GoCardlessSDK
{
    public static function postByRedirectFlowId(
        string $redirect_flow_id,
        Post|null $body = null,
        CompletePost $headers = new CompletePost(),
        ?Connector $connector = null,
    ): RedirectFlowSingleResourceResponse {
        /** @var RedirectFlowSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/redirect_flows/{redirect_flow_id}/actions/complete',
            path: new UriParams(['redirect_flow_id' => $redirect_flow_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => RedirectFlowSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
