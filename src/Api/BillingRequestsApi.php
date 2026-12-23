<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BillingRequestMultiResourceResponse, BillingRequestSingleResourceResponse, CreateBillingRequestBody,
    CreateBillingRequestResponse400, CreateBillingRequestResponse401, CreateBillingRequestResponse404,
    CreateBillingRequestResponse422, CreateBillingRequestResponse500, GetBillingRequestsResponse400,
    GetBillingRequestsResponse401, GetBillingRequestsResponse404, GetBillingRequestsResponse422,
    GetBillingRequestsResponse500, ListBillingRequestResponse400, ListBillingRequestResponse401,
    ListBillingRequestResponse404, ListBillingRequestResponse422, ListBillingRequestResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListBillingRequestQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestsApi extends GoCardlessSDK
{
    public static function get(
        ?ListBillingRequestQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestMultiResourceResponse {
        /** @var BillingRequestMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/billing_requests',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestMultiResourceResponse::class, 400 => ListBillingRequestResponse400::class, 401 => ListBillingRequestResponse401::class, 404 => ListBillingRequestResponse404::class, 422 => ListBillingRequestResponse422::class, 500 => ListBillingRequestResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateBillingRequestBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BillingRequestSingleResourceResponse::class, 400 => CreateBillingRequestResponse400::class, 401 => CreateBillingRequestResponse401::class, 404 => CreateBillingRequestResponse404::class, 422 => CreateBillingRequestResponse422::class, 500 => CreateBillingRequestResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBillingRequestId(
        string $billing_request_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/billing_requests/{billing_request_id}',
            path: new UriParams(['billing_request_id' => $billing_request_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestSingleResourceResponse::class, 400 => GetBillingRequestsResponse400::class, 401 => GetBillingRequestsResponse401::class, 404 => GetBillingRequestsResponse404::class, 422 => GetBillingRequestsResponse422::class, 500 => GetBillingRequestsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
