<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\Payments\ByPaymentId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\PaymentSingleResourceResponse;
use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Actions\Retry\Post;
use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Actions\Retry\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\Payments\ByPaymentId\Actions\Retry\Post as RetryPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RetryApi extends GoCardlessSDK
{
    public static function postByPaymentId(
        string $payment_id,
        Post|null $body = null,
        RetryPost $headers = new RetryPost(),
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
            responses: [200 => PaymentSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
