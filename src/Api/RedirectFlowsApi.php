<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateRedirectFlowBody, CreateRedirectFlowResponse400, CreateRedirectFlowResponse401, CreateRedirectFlowResponse404,
    CreateRedirectFlowResponse422, CreateRedirectFlowResponse500, GetRedirectFlowsResponse400,
    GetRedirectFlowsResponse401, GetRedirectFlowsResponse404, GetRedirectFlowsResponse422, GetRedirectFlowsResponse500,
    RedirectFlowSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RedirectFlowsApi extends GoCardlessSDK
{
    public static function post(
        CreateRedirectFlowBody|null $body = null,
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
            responses: [201 => RedirectFlowSingleResourceResponse::class, 400 => CreateRedirectFlowResponse400::class, 401 => CreateRedirectFlowResponse401::class, 404 => CreateRedirectFlowResponse404::class, 422 => CreateRedirectFlowResponse422::class, 500 => CreateRedirectFlowResponse500::class],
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
            responses: [200 => RedirectFlowSingleResourceResponse::class, 400 => GetRedirectFlowsResponse400::class, 401 => GetRedirectFlowsResponse401::class, 404 => GetRedirectFlowsResponse404::class, 422 => GetRedirectFlowsResponse422::class, 500 => GetRedirectFlowsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
