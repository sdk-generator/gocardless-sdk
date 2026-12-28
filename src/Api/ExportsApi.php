<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{ExportMultiResourceResponse, ExportSingleResourceResponse};
use \GoCardlessSDK\DTOs\Exports\ByExportId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\Exports\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\Exports\Get as ExportsGet;
use \GoCardlessSDK\Headers\Exports\ByExportId\Get as ByExportIdGet;
use \GoCardlessSDK\Query\Exports\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ExportsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        ExportsGet $headers = new ExportsGet(),
        ?Connector $connector = null,
    ): ExportMultiResourceResponse {
        /** @var ExportMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/exports',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ExportMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByExportId(
        string $export_id,
        ByExportIdGet $headers = new ByExportIdGet(),
        ?Connector $connector = null,
    ): ExportSingleResourceResponse {
        /** @var ExportSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/exports/{export_id}',
            path: new UriParams(['export_id' => $export_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ExportSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
