<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\Payments\ByPaymentId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\PaymentSingleResourceResponse;
use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Actions\Cancel\Post;
use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Actions\Cancel\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\Payments\ByPaymentId\Actions\Cancel\Post as CancelPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CancelApi extends GoCardlessSDK
{
    public static function postByPaymentId(
        string $payment_id,
        Post|null $body = null,
        CancelPost $headers = new CancelPost(),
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
            responses: [200 => PaymentSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
