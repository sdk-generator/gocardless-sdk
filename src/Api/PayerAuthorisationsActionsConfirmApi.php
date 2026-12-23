<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    ConfirmPayerAuthorisationResponse400, ConfirmPayerAuthorisationResponse401, ConfirmPayerAuthorisationResponse404,
    ConfirmPayerAuthorisationResponse422, ConfirmPayerAuthorisationResponse500, PayerAuthorisationSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PayerAuthorisationsActionsConfirmApi extends GoCardlessSDK
{
    public static function postByPayerAuthorisationId(
        string $payer_authorisation_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PayerAuthorisationSingleResourceResponse {
        /** @var PayerAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/payer_authorisations/{payer_authorisation_id}/actions/confirm',
            path: new UriParams(['payer_authorisation_id' => $payer_authorisation_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayerAuthorisationSingleResourceResponse::class, 400 => ConfirmPayerAuthorisationResponse400::class, 401 => ConfirmPayerAuthorisationResponse401::class, 404 => ConfirmPayerAuthorisationResponse404::class, 422 => ConfirmPayerAuthorisationResponse422::class, 500 => ConfirmPayerAuthorisationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
