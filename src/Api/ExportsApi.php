<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    ExportMultiResourceResponse, ExportSingleResourceResponse, GetExportsResponse400, GetExportsResponse401,
    GetExportsResponse404, GetExportsResponse422, GetExportsResponse500, ListExportResponse400, ListExportResponse401,
    ListExportResponse404, ListExportResponse422, ListExportResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\AfterBeforeLimitQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ExportsApi extends GoCardlessSDK
{
    public static function get(
        ?AfterBeforeLimitQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => ExportMultiResourceResponse::class, 400 => ListExportResponse400::class, 401 => ListExportResponse401::class, 404 => ListExportResponse404::class, 422 => ListExportResponse422::class, 500 => ListExportResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByExportId(
        string $export_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => ExportSingleResourceResponse::class, 400 => GetExportsResponse400::class, 401 => GetExportsResponse401::class, 404 => GetExportsResponse404::class, 422 => GetExportsResponse422::class, 500 => GetExportsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
