<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\MandateImports\ByMandateImportId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\MandateImportSingleResourceResponse;
use \GoCardlessSDK\DTOs\MandateImports\ByMandateImportId\Actions\Submit\Post;
use \GoCardlessSDK\DTOs\MandateImports\ByMandateImportId\Actions\Submit\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\MandateImports\ByMandateImportId\Actions\Submit\Post as SubmitPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubmitApi extends GoCardlessSDK
{
    public static function postByMandateImportId(
        string $mandate_import_id,
        Post|null $body = null,
        SubmitPost $headers = new SubmitPost(),
        ?Connector $connector = null,
    ): MandateImportSingleResourceResponse {
        /** @var MandateImportSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mandate_imports/{mandate_import_id}/actions/submit',
            path: new UriParams(['mandate_import_id' => $mandate_import_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateImportSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
