<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateOutboundPaymentImportBody, CreateOutboundPaymentImportResponse400, CreateOutboundPaymentImportResponse401,
    CreateOutboundPaymentImportResponse404, CreateOutboundPaymentImportResponse422,
    CreateOutboundPaymentImportResponse500, GetOutboundPaymentImportsResponse400, GetOutboundPaymentImportsResponse401,
    GetOutboundPaymentImportsResponse404, GetOutboundPaymentImportsResponse422, GetOutboundPaymentImportsResponse500,
    ListOutboundPaymentImportResponse400, ListOutboundPaymentImportResponse401, ListOutboundPaymentImportResponse404,
    ListOutboundPaymentImportResponse422, ListOutboundPaymentImportResponse500,
    OutboundPaymentImportMultiResourceResponse, OutboundPaymentImportSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListOutboundPaymentImportQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OutboundPaymentImportsApi extends GoCardlessSDK
{
    public static function get(
        ?ListOutboundPaymentImportQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentImportMultiResourceResponse {
        /** @var OutboundPaymentImportMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/outbound_payment_imports',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentImportMultiResourceResponse::class, 400 => ListOutboundPaymentImportResponse400::class, 401 => ListOutboundPaymentImportResponse401::class, 404 => ListOutboundPaymentImportResponse404::class, 422 => ListOutboundPaymentImportResponse422::class, 500 => ListOutboundPaymentImportResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateOutboundPaymentImportBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentImportSingleResourceResponse {
        /** @var OutboundPaymentImportSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/outbound_payment_imports',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => OutboundPaymentImportSingleResourceResponse::class, 400 => CreateOutboundPaymentImportResponse400::class, 401 => CreateOutboundPaymentImportResponse401::class, 404 => CreateOutboundPaymentImportResponse404::class, 422 => CreateOutboundPaymentImportResponse422::class, 500 => CreateOutboundPaymentImportResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByOutboundPaymentImportId(
        string $outbound_payment_import_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentImportSingleResourceResponse {
        /** @var OutboundPaymentImportSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/outbound_payment_imports/{outbound_payment_import_id}',
            path: new UriParams(['outbound_payment_import_id' => $outbound_payment_import_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentImportSingleResourceResponse::class, 400 => GetOutboundPaymentImportsResponse400::class, 401 => GetOutboundPaymentImportsResponse401::class, 404 => GetOutboundPaymentImportsResponse404::class, 422 => GetOutboundPaymentImportsResponse422::class, 500 => GetOutboundPaymentImportsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
