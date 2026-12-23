<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestSingleResourceResponse, ConfirmPayerDetailsBillingRequestBody,
    ConfirmPayerDetailsBillingRequestResponse400, ConfirmPayerDetailsBillingRequestResponse401,
    ConfirmPayerDetailsBillingRequestResponse404, ConfirmPayerDetailsBillingRequestResponse422,
    ConfirmPayerDetailsBillingRequestResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestsActionsConfirmPayerDetailsApi extends GoCardlessSDK
{
    public static function postByBillingRequestId(
        string $billing_request_id,
        ConfirmPayerDetailsBillingRequestBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests/{billing_request_id}/actions/confirm_payer_details',
            path: new UriParams(['billing_request_id' => $billing_request_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestSingleResourceResponse::class, 400 => ConfirmPayerDetailsBillingRequestResponse400::class, 401 => ConfirmPayerDetailsBillingRequestResponse401::class, 404 => ConfirmPayerDetailsBillingRequestResponse404::class, 422 => ConfirmPayerDetailsBillingRequestResponse422::class, 500 => ConfirmPayerDetailsBillingRequestResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
