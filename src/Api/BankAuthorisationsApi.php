<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BankAuthorisationSingleResourceResponse, CreateBankAuthorisationBody, CreateBankAuthorisationResponse400,
    CreateBankAuthorisationResponse401, CreateBankAuthorisationResponse404, CreateBankAuthorisationResponse422,
    CreateBankAuthorisationResponse500, GetBankAuthorisationsResponse400, GetBankAuthorisationsResponse401,
    GetBankAuthorisationsResponse404, GetBankAuthorisationsResponse422, GetBankAuthorisationsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BankAuthorisationsApi extends GoCardlessSDK
{
    public static function post(
        CreateBankAuthorisationBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BankAuthorisationSingleResourceResponse {
        /** @var BankAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/bank_authorisations',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BankAuthorisationSingleResourceResponse::class, 400 => CreateBankAuthorisationResponse400::class, 401 => CreateBankAuthorisationResponse401::class, 404 => CreateBankAuthorisationResponse404::class, 422 => CreateBankAuthorisationResponse422::class, 500 => CreateBankAuthorisationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBankAuthorisationId(
        string $bank_authorisation_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BankAuthorisationSingleResourceResponse {
        /** @var BankAuthorisationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/bank_authorisations/{bank_authorisation_id}',
            path: new UriParams(['bank_authorisation_id' => $bank_authorisation_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BankAuthorisationSingleResourceResponse::class, 400 => GetBankAuthorisationsResponse400::class, 401 => GetBankAuthorisationsResponse401::class, 404 => GetBankAuthorisationsResponse404::class, 422 => GetBankAuthorisationsResponse422::class, 500 => GetBankAuthorisationsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
