<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestFlowSingleResourceResponse, InitialiseBillingRequestFlowResponse400,
    InitialiseBillingRequestFlowResponse401, InitialiseBillingRequestFlowResponse404,
    InitialiseBillingRequestFlowResponse422, InitialiseBillingRequestFlowResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestFlowsActionsInitialiseApi extends GoCardlessSDK
{
    public static function postByBillingRequestFlowId(
        string $billing_request_flow_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestFlowSingleResourceResponse {
        /** @var BillingRequestFlowSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_request_flows/{billing_request_flow_id}/actions/initialise',
            path: new UriParams(['billing_request_flow_id' => $billing_request_flow_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestFlowSingleResourceResponse::class, 400 => InitialiseBillingRequestFlowResponse400::class, 401 => InitialiseBillingRequestFlowResponse401::class, 404 => InitialiseBillingRequestFlowResponse404::class, 422 => InitialiseBillingRequestFlowResponse422::class, 500 => InitialiseBillingRequestFlowResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
