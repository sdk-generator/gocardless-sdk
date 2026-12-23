<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateCustomerBankAccountBody, CreateCustomerBankAccountResponse400, CreateCustomerBankAccountResponse401,
    CreateCustomerBankAccountResponse404, CreateCustomerBankAccountResponse422, CreateCustomerBankAccountResponse500,
    CustomerBankAccountMultiResourceResponse, CustomerBankAccountSingleResourceResponse,
    GetCustomerBankAccountsResponse400, GetCustomerBankAccountsResponse401, GetCustomerBankAccountsResponse404,
    GetCustomerBankAccountsResponse422, GetCustomerBankAccountsResponse500, ListCustomerBankAccountResponse400,
    ListCustomerBankAccountResponse401, ListCustomerBankAccountResponse404, ListCustomerBankAccountResponse422,
    ListCustomerBankAccountResponse500, UpdateCustomerBankAccountsBody, UpdateCustomerBankAccountsResponse400,
    UpdateCustomerBankAccountsResponse401, UpdateCustomerBankAccountsResponse404, UpdateCustomerBankAccountsResponse422,
    UpdateCustomerBankAccountsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListCustomerBankAccountQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomerBankAccountsApi extends GoCardlessSDK
{
    public static function get(
        ?ListCustomerBankAccountQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CustomerBankAccountMultiResourceResponse {
        /** @var CustomerBankAccountMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/customer_bank_accounts',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CustomerBankAccountMultiResourceResponse::class, 400 => ListCustomerBankAccountResponse400::class, 401 => ListCustomerBankAccountResponse401::class, 404 => ListCustomerBankAccountResponse404::class, 422 => ListCustomerBankAccountResponse422::class, 500 => ListCustomerBankAccountResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateCustomerBankAccountBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CustomerBankAccountSingleResourceResponse {
        /** @var CustomerBankAccountSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/customer_bank_accounts',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => CustomerBankAccountSingleResourceResponse::class, 400 => CreateCustomerBankAccountResponse400::class, 401 => CreateCustomerBankAccountResponse401::class, 404 => CreateCustomerBankAccountResponse404::class, 422 => CreateCustomerBankAccountResponse422::class, 500 => CreateCustomerBankAccountResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCustomerBankAccountId(
        string $customer_bank_account_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CustomerBankAccountSingleResourceResponse {
        /** @var CustomerBankAccountSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/customer_bank_accounts/{customer_bank_account_id}',
            path: new UriParams(['customer_bank_account_id' => $customer_bank_account_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CustomerBankAccountSingleResourceResponse::class, 400 => GetCustomerBankAccountsResponse400::class, 401 => GetCustomerBankAccountsResponse401::class, 404 => GetCustomerBankAccountsResponse404::class, 422 => GetCustomerBankAccountsResponse422::class, 500 => GetCustomerBankAccountsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCustomerBankAccountId(
        string $customer_bank_account_id,
        UpdateCustomerBankAccountsBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CustomerBankAccountSingleResourceResponse {
        /** @var CustomerBankAccountSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/customer_bank_accounts/{customer_bank_account_id}',
            path: new UriParams(['customer_bank_account_id' => $customer_bank_account_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CustomerBankAccountSingleResourceResponse::class, 400 => UpdateCustomerBankAccountsResponse400::class, 401 => UpdateCustomerBankAccountsResponse401::class, 404 => UpdateCustomerBankAccountsResponse404::class, 422 => UpdateCustomerBankAccountsResponse422::class, 500 => UpdateCustomerBankAccountsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
