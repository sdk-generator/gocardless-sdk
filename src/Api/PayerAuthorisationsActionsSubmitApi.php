<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    PayerAuthorisationSingleResourceResponse, SubmitPayerAuthorisationResponse400, SubmitPayerAuthorisationResponse401,
    SubmitPayerAuthorisationResponse404, SubmitPayerAuthorisationResponse422, SubmitPayerAuthorisationResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PayerAuthorisationsActionsSubmitApi extends GoCardlessSDK
{
    public static function postByPayerAuthorisationId(
        string $payer_authorisation_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PayerAuthorisationSingleResourceResponse {
        /** @var PayerAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/payer_authorisations/{payer_authorisation_id}/actions/submit',
            path: new UriParams(['payer_authorisation_id' => $payer_authorisation_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayerAuthorisationSingleResourceResponse::class, 400 => SubmitPayerAuthorisationResponse400::class, 401 => SubmitPayerAuthorisationResponse401::class, 404 => SubmitPayerAuthorisationResponse404::class, 422 => SubmitPayerAuthorisationResponse422::class, 500 => SubmitPayerAuthorisationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
