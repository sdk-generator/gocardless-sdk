<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestSingleResourceResponse, SelectInstitutionBillingRequestBody,
    SelectInstitutionBillingRequestResponse400, SelectInstitutionBillingRequestResponse401,
    SelectInstitutionBillingRequestResponse404, SelectInstitutionBillingRequestResponse422,
    SelectInstitutionBillingRequestResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestsActionsSelectInstitutionApi extends GoCardlessSDK
{
    public static function postByBillingRequestId(
        string $billing_request_id,
        SelectInstitutionBillingRequestBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests/{billing_request_id}/actions/select_institution',
            path: new UriParams(['billing_request_id' => $billing_request_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestSingleResourceResponse::class, 400 => SelectInstitutionBillingRequestResponse400::class, 401 => SelectInstitutionBillingRequestResponse401::class, 404 => SelectInstitutionBillingRequestResponse404::class, 422 => SelectInstitutionBillingRequestResponse422::class, 500 => SelectInstitutionBillingRequestResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
