<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\PayerAuthorisations\ByPayerAuthorisationId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\PayerAuthorisationSingleResourceResponse;
use \GoCardlessSDK\DTOs\PayerAuthorisations\ByPayerAuthorisationId\Actions\Confirm\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\PayerAuthorisations\ByPayerAuthorisationId\Actions\Confirm\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ConfirmApi extends GoCardlessSDK
{
    public static function postByPayerAuthorisationId(
        string $payer_authorisation_id,
        Post $headers = new Post(),
        ?Connector $connector = null,
    ): PayerAuthorisationSingleResourceResponse {
        /** @var PayerAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/payer_authorisations/{payer_authorisation_id}/actions/confirm',
            path: new UriParams(['payer_authorisation_id' => $payer_authorisation_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayerAuthorisationSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
