<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateOutboundPaymentBody, CreateOutboundPaymentResponse400, CreateOutboundPaymentResponse401,
    CreateOutboundPaymentResponse404, CreateOutboundPaymentResponse422, CreateOutboundPaymentResponse500,
    GetOutboundPaymentsResponse400, GetOutboundPaymentsResponse401, GetOutboundPaymentsResponse404,
    GetOutboundPaymentsResponse422, GetOutboundPaymentsResponse500, ListOutboundPaymentResponse400,
    ListOutboundPaymentResponse401, ListOutboundPaymentResponse404, ListOutboundPaymentResponse422,
    ListOutboundPaymentResponse500, OutboundPaymentMultiResourceResponse, OutboundPaymentSingleResourceResponse,
    UpdateOutboundPaymentsBody, UpdateOutboundPaymentsResponse400, UpdateOutboundPaymentsResponse401,
    UpdateOutboundPaymentsResponse404, UpdateOutboundPaymentsResponse422, UpdateOutboundPaymentsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListOutboundPaymentQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OutboundPaymentsApi extends GoCardlessSDK
{
    public static function get(
        ?ListOutboundPaymentQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentMultiResourceResponse {
        /** @var OutboundPaymentMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/outbound_payments',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentMultiResourceResponse::class, 400 => ListOutboundPaymentResponse400::class, 401 => ListOutboundPaymentResponse401::class, 404 => ListOutboundPaymentResponse404::class, 422 => ListOutboundPaymentResponse422::class, 500 => ListOutboundPaymentResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateOutboundPaymentBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentSingleResourceResponse {
        /** @var OutboundPaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/outbound_payments',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => OutboundPaymentSingleResourceResponse::class, 400 => CreateOutboundPaymentResponse400::class, 401 => CreateOutboundPaymentResponse401::class, 404 => CreateOutboundPaymentResponse404::class, 422 => CreateOutboundPaymentResponse422::class, 500 => CreateOutboundPaymentResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByOutboundPaymentId(
        string $outbound_payment_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentSingleResourceResponse {
        /** @var OutboundPaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/outbound_payments/{outbound_payment_id}',
            path: new UriParams(['outbound_payment_id' => $outbound_payment_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentSingleResourceResponse::class, 400 => GetOutboundPaymentsResponse400::class, 401 => GetOutboundPaymentsResponse401::class, 404 => GetOutboundPaymentsResponse404::class, 422 => GetOutboundPaymentsResponse422::class, 500 => GetOutboundPaymentsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByOutboundPaymentId(
        string $outbound_payment_id,
        UpdateOutboundPaymentsBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentSingleResourceResponse {
        /** @var OutboundPaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/outbound_payments/{outbound_payment_id}',
            path: new UriParams(['outbound_payment_id' => $outbound_payment_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentSingleResourceResponse::class, 400 => UpdateOutboundPaymentsResponse400::class, 401 => UpdateOutboundPaymentsResponse401::class, 404 => UpdateOutboundPaymentsResponse404::class, 422 => UpdateOutboundPaymentsResponse422::class, 500 => UpdateOutboundPaymentsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
