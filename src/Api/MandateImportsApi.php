<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateMandateImportBody, CreateMandateImportResponse400, CreateMandateImportResponse401,
    CreateMandateImportResponse404, CreateMandateImportResponse422, CreateMandateImportResponse500,
    GetMandateImportsResponse400, GetMandateImportsResponse401, GetMandateImportsResponse404,
    GetMandateImportsResponse422, GetMandateImportsResponse500, MandateImportSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandateImportsApi extends GoCardlessSDK
{
    public static function post(
        CreateMandateImportBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [201 => MandateImportSingleResourceResponse::class, 400 => CreateMandateImportResponse400::class, 401 => CreateMandateImportResponse401::class, 404 => CreateMandateImportResponse404::class, 422 => CreateMandateImportResponse422::class, 500 => CreateMandateImportResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMandateImportId(
        string $mandate_import_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => MandateImportSingleResourceResponse::class, 400 => GetMandateImportsResponse400::class, 401 => GetMandateImportsResponse401::class, 404 => GetMandateImportsResponse404::class, 422 => GetMandateImportsResponse422::class, 500 => GetMandateImportsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
