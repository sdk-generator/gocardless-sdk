<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CancelMandateImportBody, CancelMandateImportResponse400, CancelMandateImportResponse401,
    CancelMandateImportResponse404, CancelMandateImportResponse422, CancelMandateImportResponse500,
    MandateImportSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandateImportsActionsCancelApi extends GoCardlessSDK
{
    public static function postByMandateImportId(
        string $mandate_import_id,
        CancelMandateImportBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): MandateImportSingleResourceResponse {
        /** @var MandateImportSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mandate_imports/{mandate_import_id}/actions/cancel',
            path: new UriParams(['mandate_import_id' => $mandate_import_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateImportSingleResourceResponse::class, 400 => CancelMandateImportResponse400::class, 401 => CancelMandateImportResponse401::class, 404 => CancelMandateImportResponse404::class, 422 => CancelMandateImportResponse422::class, 500 => CancelMandateImportResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
