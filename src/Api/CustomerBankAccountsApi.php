<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{CustomerBankAccountMultiResourceResponse, CustomerBankAccountSingleResourceResponse};
use \GoCardlessSDK\DTOs\CustomerBankAccounts\Post;
use \GoCardlessSDK\DTOs\CustomerBankAccounts\ByCustomerBankAccountId\Put;
use \GoCardlessSDK\DTOs\CustomerBankAccounts\ByCustomerBankAccountId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\CustomerBankAccounts\ByCustomerBankAccountId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\CustomerBankAccounts\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\CustomerBankAccounts\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\CustomerBankAccounts\{Get as CustomerBankAccountsGet, Post as CustomerBankAccountsPost};
use \GoCardlessSDK\Headers\CustomerBankAccounts\ByCustomerBankAccountId\{
    Get as ByCustomerBankAccountIdGet, Put as ByCustomerBankAccountIdPut
};
use \GoCardlessSDK\Query\CustomerBankAccounts\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomerBankAccountsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        CustomerBankAccountsGet $headers = new CustomerBankAccountsGet(),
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
            responses: [200 => CustomerBankAccountMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        CustomerBankAccountsPost $headers = new CustomerBankAccountsPost(),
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
            responses: [201 => CustomerBankAccountSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCustomerBankAccountId(
        string $customer_bank_account_id,
        ByCustomerBankAccountIdGet $headers = new ByCustomerBankAccountIdGet(),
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
            responses: [200 => CustomerBankAccountSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCustomerBankAccountId(
        string $customer_bank_account_id,
        Put|null $body = null,
        ByCustomerBankAccountIdPut $headers = new ByCustomerBankAccountIdPut(),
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
            responses: [200 => CustomerBankAccountSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
