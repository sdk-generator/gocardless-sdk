<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\MandateImportSingleResourceResponse;
use \GoCardlessSDK\DTOs\MandateImports\Post;
use \GoCardlessSDK\DTOs\MandateImports\ByMandateImportId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\MandateImports\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\MandateImports\Post as MandateImportsPost;
use \GoCardlessSDK\Headers\MandateImports\ByMandateImportId\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandateImportsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        MandateImportsPost $headers = new MandateImportsPost(),
        ?Connector $connector = null,
    ): MandateImportSingleResourceResponse {
        /** @var MandateImportSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mandate_imports',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => MandateImportSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMandateImportId(
        string $mandate_import_id,
        Get $headers = new Get(),
        ?Connector $connector = null,
    ): MandateImportSingleResourceResponse {
        /** @var MandateImportSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/mandate_imports/{mandate_import_id}',
            path: new UriParams(['mandate_import_id' => $mandate_import_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateImportSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
