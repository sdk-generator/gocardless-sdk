<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetTransferredMandatesResponse400, GetTransferredMandatesResponse401, GetTransferredMandatesResponse404,
    GetTransferredMandatesResponse422, GetTransferredMandatesResponse500, TransferredMandateSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TransferredMandatesApi extends GoCardlessSDK
{
    public static function getByMandateId(
        string $mandate_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): TransferredMandateSingleResourceResponse {
        /** @var TransferredMandateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/transferred_mandates/{mandate_id}',
            path: new UriParams(['mandate_id' => $mandate_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TransferredMandateSingleResourceResponse::class, 400 => GetTransferredMandatesResponse400::class, 401 => GetTransferredMandatesResponse401::class, 404 => GetTransferredMandatesResponse404::class, 422 => GetTransferredMandatesResponse422::class, 500 => GetTransferredMandatesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
