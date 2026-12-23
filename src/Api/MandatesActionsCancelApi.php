<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CancelMandateBody, CancelMandateResponse400, CancelMandateResponse401, CancelMandateResponse404,
    CancelMandateResponse422, CancelMandateResponse500, MandateSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandatesActionsCancelApi extends GoCardlessSDK
{
    public static function postByMandateId(
        string $mandate_id,
        CancelMandateBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): MandateSingleResourceResponse {
        /** @var MandateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mandates/{mandate_id}/actions/cancel',
            path: new UriParams(['mandate_id' => $mandate_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateSingleResourceResponse::class, 400 => CancelMandateResponse400::class, 401 => CancelMandateResponse401::class, 404 => CancelMandateResponse404::class, 422 => CancelMandateResponse422::class, 500 => CancelMandateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
