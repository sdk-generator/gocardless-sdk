<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    PaymentSingleResourceResponse, RetryPaymentBody, RetryPaymentResponse400, RetryPaymentResponse401,
    RetryPaymentResponse404, RetryPaymentResponse422, RetryPaymentResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentsActionsRetryApi extends GoCardlessSDK
{
    public static function postByPaymentId(
        string $payment_id,
        RetryPaymentBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PaymentSingleResourceResponse {
        /** @var PaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/payments/{payment_id}/actions/retry',
            path: new UriParams(['payment_id' => $payment_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentSingleResourceResponse::class, 400 => RetryPaymentResponse400::class, 401 => RetryPaymentResponse401::class, 404 => RetryPaymentResponse404::class, 422 => RetryPaymentResponse422::class, 500 => RetryPaymentResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
