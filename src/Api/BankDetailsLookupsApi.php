<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BankDetailsLookupSingleResourceResponse, CreateBankDetailsLookupBody, CreateBankDetailsLookupResponse400,
    CreateBankDetailsLookupResponse401, CreateBankDetailsLookupResponse404, CreateBankDetailsLookupResponse422,
    CreateBankDetailsLookupResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BankDetailsLookupsApi extends GoCardlessSDK
{
    public static function post(
        CreateBankDetailsLookupBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BankDetailsLookupSingleResourceResponse {
        /** @var BankDetailsLookupSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/bank_details_lookups',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BankDetailsLookupSingleResourceResponse::class, 400 => CreateBankDetailsLookupResponse400::class, 401 => CreateBankDetailsLookupResponse401::class, 404 => CreateBankDetailsLookupResponse404::class, 422 => CreateBankDetailsLookupResponse422::class, 500 => CreateBankDetailsLookupResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
