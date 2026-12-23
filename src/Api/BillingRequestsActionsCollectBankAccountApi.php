<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestSingleResourceResponse, CollectBankAccountBillingRequestBody,
    CollectBankAccountBillingRequestResponse400, CollectBankAccountBillingRequestResponse401,
    CollectBankAccountBillingRequestResponse404, CollectBankAccountBillingRequestResponse422,
    CollectBankAccountBillingRequestResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestsActionsCollectBankAccountApi extends GoCardlessSDK
{
    public static function postByBillingRequestId(
        string $billing_request_id,
        CollectBankAccountBillingRequestBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests/{billing_request_id}/actions/collect_bank_account',
            path: new UriParams(['billing_request_id' => $billing_request_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestSingleResourceResponse::class, 400 => CollectBankAccountBillingRequestResponse400::class, 401 => CollectBankAccountBillingRequestResponse401::class, 404 => CollectBankAccountBillingRequestResponse404::class, 422 => CollectBankAccountBillingRequestResponse422::class, 500 => CollectBankAccountBillingRequestResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
