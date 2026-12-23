<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    MandateImportSingleResourceResponse, SubmitMandateImportBody, SubmitMandateImportResponse400,
    SubmitMandateImportResponse401, SubmitMandateImportResponse404, SubmitMandateImportResponse422,
    SubmitMandateImportResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandateImportsActionsSubmitApi extends GoCardlessSDK
{
    public static function postByMandateImportId(
        string $mandate_import_id,
        SubmitMandateImportBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => MandateImportSingleResourceResponse::class, 400 => SubmitMandateImportResponse400::class, 401 => SubmitMandateImportResponse401::class, 404 => SubmitMandateImportResponse404::class, 422 => SubmitMandateImportResponse422::class, 500 => SubmitMandateImportResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
