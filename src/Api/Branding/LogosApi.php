<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\Branding;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\LogoSingleResourceResponse;
use \GoCardlessSDK\DTOs\Branding\Logos\Post;
use \GoCardlessSDK\DTOs\Branding\Logos\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\Branding\Logos\Post as LogosPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LogosApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        LogosPost $headers = new LogosPost(),
        ?Connector $connector = null,
    ): LogoSingleResourceResponse {
        /** @var LogoSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/branding/logos',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => LogoSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
