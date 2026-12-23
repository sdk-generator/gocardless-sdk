<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateMandateImportEntryBody, CreateMandateImportEntryResponse400, CreateMandateImportEntryResponse401,
    CreateMandateImportEntryResponse404, CreateMandateImportEntryResponse422, CreateMandateImportEntryResponse500,
    ListMandateImportEntryResponse400, ListMandateImportEntryResponse401, ListMandateImportEntryResponse404,
    ListMandateImportEntryResponse422, ListMandateImportEntryResponse500, MandateImportEntryMultiResourceResponse,
    MandateImportEntrySingleResourceResponse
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
            responses: [200 => MandateImportEntryMultiResourceResponse::class, 400 => ListMandateImportEntryResponse400::class, 401 => ListMandateImportEntryResponse401::class, 404 => ListMandateImportEntryResponse404::class, 422 => ListMandateImportEntryResponse422::class, 500 => ListMandateImportEntryResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateMandateImportEntryBody|null $body = null,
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
            responses: [201 => MandateImportEntrySingleResourceResponse::class, 400 => CreateMandateImportEntryResponse400::class, 401 => CreateMandateImportEntryResponse401::class, 404 => CreateMandateImportEntryResponse404::class, 422 => CreateMandateImportEntryResponse422::class, 500 => CreateMandateImportEntryResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
