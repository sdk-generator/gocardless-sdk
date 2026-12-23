<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{MandateImportEntryMultiResourceResponse, MandateImportEntrySingleResourceResponse};
use \GoCardlessSDK\DTOs\MandateImportEntries\Post;
use \GoCardlessSDK\DTOs\MandateImportEntries\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\MandateImportEntries\Post\{
    Response400 as Response4002, Response401 as Response4012, Response404 as Response4042, Response422 as Response4222,
    Response500 as Response5002
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListMandateImportEntryQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MandateImportEntriesApi extends GoCardlessSDK
{
    public static function get(
        ListMandateImportEntryQuery $query,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [201 => MandateImportEntrySingleResourceResponse::class, 400 => Response4002::class, 401 => Response4012::class, 404 => Response4042::class, 422 => Response4222::class, 500 => Response5002::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
