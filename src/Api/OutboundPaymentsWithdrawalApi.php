<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    OutboundPaymentSingleResourceResponse, WithdrawalOutboundPaymentsBody, WithdrawalOutboundPaymentsResponse400,
    WithdrawalOutboundPaymentsResponse401, WithdrawalOutboundPaymentsResponse404, WithdrawalOutboundPaymentsResponse422,
    WithdrawalOutboundPaymentsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OutboundPaymentsWithdrawalApi extends GoCardlessSDK
{
    public static function post(
        WithdrawalOutboundPaymentsBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentSingleResourceResponse {
        /** @var OutboundPaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/outbound_payments/withdrawal',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => OutboundPaymentSingleResourceResponse::class, 400 => WithdrawalOutboundPaymentsResponse400::class, 401 => WithdrawalOutboundPaymentsResponse401::class, 404 => WithdrawalOutboundPaymentsResponse404::class, 422 => WithdrawalOutboundPaymentsResponse422::class, 500 => WithdrawalOutboundPaymentsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
