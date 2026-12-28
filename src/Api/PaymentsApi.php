<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{PaymentMultiResourceResponse, PaymentSingleResourceResponse};
use \GoCardlessSDK\DTOs\Payments\Post;
use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Put;
use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\Payments\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\Payments\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\Payments\{Get as PaymentsGet, Post as PaymentsPost};
use \GoCardlessSDK\Headers\Payments\ByPaymentId\{Get as ByPaymentIdGet, Put as ByPaymentIdPut};
use \GoCardlessSDK\Query\Payments\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        PaymentsGet $headers = new PaymentsGet(),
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
            responses: [200 => PaymentMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        PaymentsPost $headers = new PaymentsPost(),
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
            responses: [201 => PaymentSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPaymentId(
        string $payment_id,
        ByPaymentIdGet $headers = new ByPaymentIdGet(),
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
            responses: [200 => PaymentSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPaymentId(
        string $payment_id,
        Put|null $body = null,
        ByPaymentIdPut $headers = new ByPaymentIdPut(),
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
            responses: [200 => PaymentSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
