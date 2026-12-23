<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestWithActionSingleResourceResponse, CreateWithActionsBillingRequestsBody,
    CreateWithActionsBillingRequestsResponse400, CreateWithActionsBillingRequestsResponse401,
    CreateWithActionsBillingRequestsResponse404, CreateWithActionsBillingRequestsResponse422,
    CreateWithActionsBillingRequestsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BillingRequestsCreateWithActionsApi extends GoCardlessSDK
{
    public static function post(
        CreateWithActionsBillingRequestsBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestWithActionSingleResourceResponse {
        /** @var BillingRequestWithActionSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests/create_with_actions',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BillingRequestWithActionSingleResourceResponse::class, 400 => CreateWithActionsBillingRequestsResponse400::class, 401 => CreateWithActionsBillingRequestsResponse401::class, 404 => CreateWithActionsBillingRequestsResponse404::class, 422 => CreateWithActionsBillingRequestsResponse422::class, 500 => CreateWithActionsBillingRequestsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
