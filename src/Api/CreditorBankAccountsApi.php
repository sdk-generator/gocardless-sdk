<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{CreditorBankAccountMultiResourceResponse, CreditorBankAccountSingleResourceResponse};
use \GoCardlessSDK\DTOs\CreditorBankAccounts\Post;
use \GoCardlessSDK\DTOs\CreditorBankAccounts\ByCreditorBankAccountId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\CreditorBankAccounts\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\DTOs\CreditorBankAccounts\Post\{
    Response400 as PostResponse400, Response401 as PostResponse401, Response404 as PostResponse404, Response422 as
    PostResponse422, Response500 as PostResponse500
};
use \GoCardlessSDK\Headers\CreditorBankAccounts\{Get as CreditorBankAccountsGet, Post as CreditorBankAccountsPost};
use \GoCardlessSDK\Headers\CreditorBankAccounts\ByCreditorBankAccountId\Get as ByCreditorBankAccountIdGet;
use \GoCardlessSDK\Query\CreditorBankAccounts\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CreditorBankAccountsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        CreditorBankAccountsGet $headers = new CreditorBankAccountsGet(),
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
            responses: [200 => CreditorBankAccountMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Post|null $body = null,
        CreditorBankAccountsPost $headers = new CreditorBankAccountsPost(),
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
            responses: [201 => CreditorBankAccountSingleResourceResponse::class, 400 => PostResponse400::class, 401 => PostResponse401::class, 404 => PostResponse404::class, 422 => PostResponse422::class, 500 => PostResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCreditorBankAccountId(
        string $creditor_bank_account_id,
        ByCreditorBankAccountIdGet $headers = new ByCreditorBankAccountIdGet(),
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
            responses: [200 => CreditorBankAccountSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
