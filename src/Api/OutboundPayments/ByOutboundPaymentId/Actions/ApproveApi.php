<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\OutboundPayments\ByOutboundPaymentId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\OutboundPaymentSingleResourceResponse;
use \GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Actions\Approve\Post;
use \GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Actions\Approve\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\OutboundPayments\ByOutboundPaymentId\Actions\Approve\Post as ApprovePost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ApproveApi extends GoCardlessSDK
{
    public static function postByOutboundPaymentId(
        string $outbound_payment_id,
        Post|null $body = null,
        ApprovePost $headers = new ApprovePost(),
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
            responses: [200 => OutboundPaymentSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
