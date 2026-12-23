<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    ApproveOutboundPaymentBody, ApproveOutboundPaymentResponse400, ApproveOutboundPaymentResponse401,
    ApproveOutboundPaymentResponse404, ApproveOutboundPaymentResponse422, ApproveOutboundPaymentResponse500,
    OutboundPaymentSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OutboundPaymentsActionsApproveApi extends GoCardlessSDK
{
    public static function postByOutboundPaymentId(
        string $outbound_payment_id,
        ApproveOutboundPaymentBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentSingleResourceResponse {
        /** @var OutboundPaymentSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/outbound_payments/{outbound_payment_id}/actions/approve',
            path: new UriParams(['outbound_payment_id' => $outbound_payment_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentSingleResourceResponse::class, 400 => ApproveOutboundPaymentResponse400::class, 401 => ApproveOutboundPaymentResponse401::class, 404 => ApproveOutboundPaymentResponse404::class, 422 => ApproveOutboundPaymentResponse422::class, 500 => ApproveOutboundPaymentResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
