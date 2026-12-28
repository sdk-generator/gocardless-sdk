<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{PaymentAccountMultiResourceResponse, PaymentAccountSingleResourceResponse};
use \GoCardlessSDK\DTOs\PaymentAccounts\ByPaymentAccountId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\PaymentAccounts\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\PaymentAccounts\Get as PaymentAccountsGet;
use \GoCardlessSDK\Headers\PaymentAccounts\ByPaymentAccountId\Get as ByPaymentAccountIdGet;
use \GoCardlessSDK\Query\PaymentAccounts\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentAccountsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        PaymentAccountsGet $headers = new PaymentAccountsGet(),
        ?Connector $connector = null,
    ): PaymentAccountMultiResourceResponse {
        /** @var PaymentAccountMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payment_accounts',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentAccountMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPaymentAccountId(
        string $payment_account_id,
        ByPaymentAccountIdGet $headers = new ByPaymentAccountIdGet(),
        ?Connector $connector = null,
    ): PaymentAccountSingleResourceResponse {
        /** @var PaymentAccountSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payment_accounts/{payment_account_id}',
            path: new UriParams(['payment_account_id' => $payment_account_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentAccountSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
