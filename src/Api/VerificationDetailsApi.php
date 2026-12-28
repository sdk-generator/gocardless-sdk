<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{VerificationDetailMultiResourceResponse, VerificationDetailSingleResourceResponse};
use \GoCardlessSDK\DTOs\VerificationDetails\Post;
use \GoCardlessSDK\DTOs\VerificationDetails\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\VerificationDetails\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\VerificationDetails\{Get as VerificationDetailsGet, Post as VerificationDetailsPost};
use \GoCardlessSDK\Query\VerificationDetails\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VerificationDetailsApi extends GoCardlessSDK
{
    public static function get(
        Get $query,
        VerificationDetailsGet $headers = new VerificationDetailsGet(),
        ?Connector $connector = null,
    ): VerificationDetailMultiResourceResponse {
        /** @var VerificationDetailMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/verification_details',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => VerificationDetailMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        VerificationDetailsPost $headers = new VerificationDetailsPost(),
        ?Connector $connector = null,
    ): VerificationDetailSingleResourceResponse {
        /** @var VerificationDetailSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/verification_details',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => VerificationDetailSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
