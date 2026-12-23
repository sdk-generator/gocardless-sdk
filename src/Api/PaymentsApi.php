<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreatePaymentBody, CreatePaymentResponse400, CreatePaymentResponse401, CreatePaymentResponse404,
    CreatePaymentResponse422, CreatePaymentResponse500, GetPaymentsResponse400, GetPaymentsResponse401,
    GetPaymentsResponse404, GetPaymentsResponse422, GetPaymentsResponse500, ListPaymentResponse400,
    ListPaymentResponse401, ListPaymentResponse404, ListPaymentResponse422, ListPaymentResponse500,
    PaymentMultiResourceResponse, PaymentSingleResourceResponse, UpdatePaymentsBody, UpdatePaymentsResponse400,
    UpdatePaymentsResponse401, UpdatePaymentsResponse404, UpdatePaymentsResponse422, UpdatePaymentsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListPaymentQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentsApi extends GoCardlessSDK
{
    public static function get(
        ?ListPaymentQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PaymentMultiResourceResponse {
        /** @var PaymentMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payments',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentMultiResourceResponse::class, 400 => ListPaymentResponse400::class, 401 => ListPaymentResponse401::class, 404 => ListPaymentResponse404::class, 422 => ListPaymentResponse422::class, 500 => ListPaymentResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreatePaymentBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PaymentSingleResourceResponse {
        /** @var PaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/payments',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => PaymentSingleResourceResponse::class, 400 => CreatePaymentResponse400::class, 401 => CreatePaymentResponse401::class, 404 => CreatePaymentResponse404::class, 422 => CreatePaymentResponse422::class, 500 => CreatePaymentResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPaymentId(
        string $payment_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PaymentSingleResourceResponse {
        /** @var PaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payments/{payment_id}',
            path: new UriParams(['payment_id' => $payment_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentSingleResourceResponse::class, 400 => GetPaymentsResponse400::class, 401 => GetPaymentsResponse401::class, 404 => GetPaymentsResponse404::class, 422 => GetPaymentsResponse422::class, 500 => GetPaymentsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPaymentId(
        string $payment_id,
        UpdatePaymentsBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PaymentSingleResourceResponse {
        /** @var PaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/payments/{payment_id}',
            path: new UriParams(['payment_id' => $payment_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentSingleResourceResponse::class, 400 => UpdatePaymentsResponse400::class, 401 => UpdatePaymentsResponse401::class, 404 => UpdatePaymentsResponse404::class, 422 => UpdatePaymentsResponse422::class, 500 => UpdatePaymentsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
