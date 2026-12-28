<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\OutboundPayments;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\OutboundPaymentSingleResourceResponse;
use \GoCardlessSDK\DTOs\OutboundPayments\Withdrawal\Post;
use \GoCardlessSDK\DTOs\OutboundPayments\Withdrawal\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\OutboundPayments\Withdrawal\Post as WithdrawalPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class WithdrawalApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        WithdrawalPost $headers = new WithdrawalPost(),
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
            responses: [201 => OutboundPaymentSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
