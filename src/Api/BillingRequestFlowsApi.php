<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestFlowSingleResourceResponse, CreateBillingRequestFlowBody, CreateBillingRequestFlowResponse400,
    CreateBillingRequestFlowResponse401, CreateBillingRequestFlowResponse404, CreateBillingRequestFlowResponse422,
    CreateBillingRequestFlowResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BillingRequestFlowsApi extends GoCardlessSDK
{
    public static function post(
        CreateBillingRequestFlowBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestFlowSingleResourceResponse {
        /** @var BillingRequestFlowSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_request_flows',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BillingRequestFlowSingleResourceResponse::class, 400 => CreateBillingRequestFlowResponse400::class, 401 => CreateBillingRequestFlowResponse401::class, 404 => CreateBillingRequestFlowResponse404::class, 422 => CreateBillingRequestFlowResponse422::class, 500 => CreateBillingRequestFlowResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
