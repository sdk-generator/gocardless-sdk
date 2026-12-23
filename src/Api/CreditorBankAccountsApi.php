<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateCreditorBankAccountBody, CreateCreditorBankAccountResponse400, CreateCreditorBankAccountResponse401,
    CreateCreditorBankAccountResponse404, CreateCreditorBankAccountResponse422, CreateCreditorBankAccountResponse500,
    CreditorBankAccountMultiResourceResponse, CreditorBankAccountSingleResourceResponse,
    GetCreditorBankAccountsResponse400, GetCreditorBankAccountsResponse401, GetCreditorBankAccountsResponse404,
    GetCreditorBankAccountsResponse422, GetCreditorBankAccountsResponse500, ListCreditorBankAccountResponse400,
    ListCreditorBankAccountResponse401, ListCreditorBankAccountResponse404, ListCreditorBankAccountResponse422,
    ListCreditorBankAccountResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListCreditorBankAccountQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CreditorBankAccountsApi extends GoCardlessSDK
{
    public static function get(
        ?ListCreditorBankAccountQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CreditorBankAccountMultiResourceResponse {
        /** @var CreditorBankAccountMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/creditor_bank_accounts',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CreditorBankAccountMultiResourceResponse::class, 400 => ListCreditorBankAccountResponse400::class, 401 => ListCreditorBankAccountResponse401::class, 404 => ListCreditorBankAccountResponse404::class, 422 => ListCreditorBankAccountResponse422::class, 500 => ListCreditorBankAccountResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateCreditorBankAccountBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CreditorBankAccountSingleResourceResponse {
        /** @var CreditorBankAccountSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/creditor_bank_accounts',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => CreditorBankAccountSingleResourceResponse::class, 400 => CreateCreditorBankAccountResponse400::class, 401 => CreateCreditorBankAccountResponse401::class, 404 => CreateCreditorBankAccountResponse404::class, 422 => CreateCreditorBankAccountResponse422::class, 500 => CreateCreditorBankAccountResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCreditorBankAccountId(
        string $creditor_bank_account_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CreditorBankAccountSingleResourceResponse {
        /** @var CreditorBankAccountSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/creditor_bank_accounts/{creditor_bank_account_id}',
            path: new UriParams(['creditor_bank_account_id' => $creditor_bank_account_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CreditorBankAccountSingleResourceResponse::class, 400 => GetCreditorBankAccountsResponse400::class, 401 => GetCreditorBankAccountsResponse401::class, 404 => GetCreditorBankAccountsResponse404::class, 422 => GetCreditorBankAccountsResponse422::class, 500 => GetCreditorBankAccountsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
