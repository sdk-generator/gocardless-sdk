<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreatePayerAuthorisationBody, CreatePayerAuthorisationResponse400, CreatePayerAuthorisationResponse401,
    CreatePayerAuthorisationResponse404, CreatePayerAuthorisationResponse422, CreatePayerAuthorisationResponse500,
    GetPayerAuthorisationsResponse400, GetPayerAuthorisationsResponse401, GetPayerAuthorisationsResponse404,
    GetPayerAuthorisationsResponse422, GetPayerAuthorisationsResponse500, PayerAuthorisationSingleResourceResponse,
    UpdatePayerAuthorisationsBody, UpdatePayerAuthorisationsResponse400, UpdatePayerAuthorisationsResponse401,
    UpdatePayerAuthorisationsResponse404, UpdatePayerAuthorisationsResponse422, UpdatePayerAuthorisationsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PayerAuthorisationsApi extends GoCardlessSDK
{
    public static function post(
        CreatePayerAuthorisationBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PayerAuthorisationSingleResourceResponse {
        /** @var PayerAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/payer_authorisations',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => PayerAuthorisationSingleResourceResponse::class, 400 => CreatePayerAuthorisationResponse400::class, 401 => CreatePayerAuthorisationResponse401::class, 404 => CreatePayerAuthorisationResponse404::class, 422 => CreatePayerAuthorisationResponse422::class, 500 => CreatePayerAuthorisationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPayerAuthorisationId(
        string $payer_authorisation_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PayerAuthorisationSingleResourceResponse {
        /** @var PayerAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payer_authorisations/{payer_authorisation_id}',
            path: new UriParams(['payer_authorisation_id' => $payer_authorisation_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayerAuthorisationSingleResourceResponse::class, 400 => GetPayerAuthorisationsResponse400::class, 401 => GetPayerAuthorisationsResponse401::class, 404 => GetPayerAuthorisationsResponse404::class, 422 => GetPayerAuthorisationsResponse422::class, 500 => GetPayerAuthorisationsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByPayerAuthorisationId(
        string $payer_authorisation_id,
        UpdatePayerAuthorisationsBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PayerAuthorisationSingleResourceResponse {
        /** @var PayerAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/payer_authorisations/{payer_authorisation_id}',
            path: new UriParams(['payer_authorisation_id' => $payer_authorisation_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayerAuthorisationSingleResourceResponse::class, 400 => UpdatePayerAuthorisationsResponse400::class, 401 => UpdatePayerAuthorisationsResponse401::class, 404 => UpdatePayerAuthorisationsResponse404::class, 422 => UpdatePayerAuthorisationsResponse422::class, 500 => UpdatePayerAuthorisationsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
