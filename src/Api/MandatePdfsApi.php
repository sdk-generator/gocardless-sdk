<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateMandatePdfBody, CreateMandatePdfResponse400, CreateMandatePdfResponse401, CreateMandatePdfResponse404,
    CreateMandatePdfResponse422, CreateMandatePdfResponse500, MandatePdfSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MandatePdfsApi extends GoCardlessSDK
{
    public static function post(
        CreateMandatePdfBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): MandatePdfSingleResourceResponse {
        /** @var MandatePdfSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mandate_pdfs',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => MandatePdfSingleResourceResponse::class, 400 => CreateMandatePdfResponse400::class, 401 => CreateMandatePdfResponse401::class, 404 => CreateMandatePdfResponse404::class, 422 => CreateMandatePdfResponse422::class, 500 => CreateMandatePdfResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
