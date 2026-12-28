<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{MandateImportEntryMultiResourceResponse, MandateImportEntrySingleResourceResponse};
use \GoCardlessSDK\DTOs\MandateImportEntries\Post;
use \GoCardlessSDK\DTOs\MandateImportEntries\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\MandateImportEntries\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\MandateImportEntries\{Get as MandateImportEntriesGet, Post as MandateImportEntriesPost};
use \GoCardlessSDK\Query\MandateImportEntries\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MandateImportEntriesApi extends GoCardlessSDK
{
    public static function get(
        Get $query,
        MandateImportEntriesGet $headers = new MandateImportEntriesGet(),
        ?Connector $connector = null,
    ): MandateImportEntryMultiResourceResponse {
        /** @var MandateImportEntryMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/mandate_import_entries',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateImportEntryMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        MandateImportEntriesPost $headers = new MandateImportEntriesPost(),
        ?Connector $connector = null,
    ): MandateImportEntrySingleResourceResponse {
        /** @var MandateImportEntrySingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mandate_import_entries',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => MandateImportEntrySingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
