<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\PaymentAccounts\ByPaymentAccountTransactionId;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\PaymentAccountTransactionMultiResourceResponse;
use \GoCardlessSDK\DTOs\PaymentAccounts\ByPaymentAccountTransactionId\Transactions\Get\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\PaymentAccounts\ByPaymentAccountTransactionId\Transactions\Get as TransactionsGet;
use \GoCardlessSDK\Query\PaymentAccounts\ByPaymentAccountTransactionId\Transactions\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TransactionsApi extends GoCardlessSDK
{
    public static function getByPaymentAccountTransactionId(
        string $payment_account_transaction_id,
        Get $query,
        TransactionsGet $headers = new TransactionsGet(),
        ?Connector $connector = null,
    ): PaymentAccountTransactionMultiResourceResponse {
        /** @var PaymentAccountTransactionMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payment_accounts/{payment_account_transaction_id}/transactions',
            path: new UriParams(['payment_account_transaction_id' => $payment_account_transaction_id]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentAccountTransactionMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
