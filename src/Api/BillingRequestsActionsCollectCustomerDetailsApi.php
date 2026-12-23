<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestSingleResourceResponse, CollectCustomerDetailsBillingRequestBody,
    CollectCustomerDetailsBillingRequestResponse400, CollectCustomerDetailsBillingRequestResponse401,
    CollectCustomerDetailsBillingRequestResponse404, CollectCustomerDetailsBillingRequestResponse422,
    CollectCustomerDetailsBillingRequestResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestsActionsCollectCustomerDetailsApi extends GoCardlessSDK
{
    public static function postByBillingRequestId(
        string $billing_request_id,
        CollectCustomerDetailsBillingRequestBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests/{billing_request_id}/actions/collect_customer_details',
            path: new UriParams(['billing_request_id' => $billing_request_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestSingleResourceResponse::class, 400 => CollectCustomerDetailsBillingRequestResponse400::class, 401 => CollectCustomerDetailsBillingRequestResponse401::class, 404 => CollectCustomerDetailsBillingRequestResponse404::class, 422 => CollectCustomerDetailsBillingRequestResponse422::class, 500 => CollectCustomerDetailsBillingRequestResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
