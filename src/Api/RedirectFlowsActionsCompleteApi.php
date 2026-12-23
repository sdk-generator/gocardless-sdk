<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CompleteRedirectFlowBody, CompleteRedirectFlowResponse400, CompleteRedirectFlowResponse401,
    CompleteRedirectFlowResponse404, CompleteRedirectFlowResponse422, CompleteRedirectFlowResponse500,
    RedirectFlowSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RedirectFlowsActionsCompleteApi extends GoCardlessSDK
{
    public static function postByRedirectFlowId(
        string $redirect_flow_id,
        CompleteRedirectFlowBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => RedirectFlowSingleResourceResponse::class, 400 => CompleteRedirectFlowResponse400::class, 401 => CompleteRedirectFlowResponse401::class, 404 => CompleteRedirectFlowResponse404::class, 422 => CompleteRedirectFlowResponse422::class, 500 => CompleteRedirectFlowResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
