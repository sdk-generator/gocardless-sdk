<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\Branding;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\PayerThemeSingleResourceResponse;
use \GoCardlessSDK\DTOs\Branding\PayerThemes\Post;
use \GoCardlessSDK\DTOs\Branding\PayerThemes\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\Branding\PayerThemes\Post as PayerThemesPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PayerThemesApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        PayerThemesPost $headers = new PayerThemesPost(),
        ?Connector $connector = null,
    ): PayerThemeSingleResourceResponse {
        /** @var PayerThemeSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/branding/payer_themes',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => PayerThemeSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
