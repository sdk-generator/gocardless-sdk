<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestSingleResourceResponse, FallbackBillingRequestResponse400, FallbackBillingRequestResponse401,
    FallbackBillingRequestResponse404, FallbackBillingRequestResponse422, FallbackBillingRequestResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestsActionsFallbackApi extends GoCardlessSDK
{
    public static function postByBillingRequestId(
        string $billing_request_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests/{billing_request_id}/actions/fallback',
            path: new UriParams(['billing_request_id' => $billing_request_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestSingleResourceResponse::class, 400 => FallbackBillingRequestResponse400::class, 401 => FallbackBillingRequestResponse401::class, 404 => FallbackBillingRequestResponse404::class, 422 => FallbackBillingRequestResponse422::class, 500 => FallbackBillingRequestResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
