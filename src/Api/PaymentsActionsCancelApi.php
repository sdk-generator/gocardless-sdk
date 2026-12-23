<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CancelPaymentBody, CancelPaymentResponse400, CancelPaymentResponse401, CancelPaymentResponse404,
    CancelPaymentResponse422, CancelPaymentResponse500, PaymentSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentsActionsCancelApi extends GoCardlessSDK
{
    public static function postByPaymentId(
        string $payment_id,
        CancelPaymentBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PaymentSingleResourceResponse {
        /** @var PaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/payments/{payment_id}/actions/cancel',
            path: new UriParams(['payment_id' => $payment_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentSingleResourceResponse::class, 400 => CancelPaymentResponse400::class, 401 => CancelPaymentResponse401::class, 404 => CancelPaymentResponse404::class, 422 => CancelPaymentResponse422::class, 500 => CancelPaymentResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
