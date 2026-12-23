<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CancelOutboundPaymentBody, CancelOutboundPaymentResponse400, CancelOutboundPaymentResponse401,
    CancelOutboundPaymentResponse404, CancelOutboundPaymentResponse422, CancelOutboundPaymentResponse500,
    OutboundPaymentSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OutboundPaymentsActionsCancelApi extends GoCardlessSDK
{
    public static function postByOutboundPaymentId(
        string $outbound_payment_id,
        CancelOutboundPaymentBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentSingleResourceResponse {
        /** @var OutboundPaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/outbound_payments/{outbound_payment_id}/actions/cancel',
            path: new UriParams(['outbound_payment_id' => $outbound_payment_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentSingleResourceResponse::class, 400 => CancelOutboundPaymentResponse400::class, 401 => CancelOutboundPaymentResponse401::class, 404 => CancelOutboundPaymentResponse404::class, 422 => CancelOutboundPaymentResponse422::class, 500 => CancelOutboundPaymentResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
