<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\MandateSingleResourceResponse;
use \GoCardlessSDK\DTOs\Mandates\ByMandateId\Actions\Reinstate\Post;
use \GoCardlessSDK\DTOs\Mandates\ByMandateId\Actions\Reinstate\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandatesActionsReinstateApi extends GoCardlessSDK
{
    public static function postByMandateId(
        string $mandate_id,
        Post|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): MandateSingleResourceResponse {
        /** @var MandateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mandates/{mandate_id}/actions/reinstate',
            path: new UriParams(['mandate_id' => $mandate_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
