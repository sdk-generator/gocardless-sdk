<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    MandateSingleResourceResponse, ReinstateMandateBody, ReinstateMandateResponse400, ReinstateMandateResponse401,
    ReinstateMandateResponse404, ReinstateMandateResponse422, ReinstateMandateResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MandatesActionsReinstateApi extends GoCardlessSDK
{
    public static function postByMandateId(
        string $mandate_id,
        ReinstateMandateBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): MandateSingleResourceResponse {
        /** @var MandateSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mandates/{mandate_id}/actions/reinstate',
            path: new UriParams(['mandate_id' => $mandate_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => MandateSingleResourceResponse::class, 400 => ReinstateMandateResponse400::class, 401 => ReinstateMandateResponse401::class, 404 => ReinstateMandateResponse404::class, 422 => ReinstateMandateResponse422::class, 500 => ReinstateMandateResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
