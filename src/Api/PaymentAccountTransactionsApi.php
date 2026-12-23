<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\PaymentAccountTransactionSingleResourceResponse;
use \GoCardlessSDK\DTOs\PaymentAccountTransactions\ByPaymentAccountTransactionId\Get\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentAccountTransactionsApi extends GoCardlessSDK
{
    public static function getByPaymentAccountTransactionId(
        string $payment_account_transaction_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PaymentAccountTransactionSingleResourceResponse {
        /** @var PaymentAccountTransactionSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payment_account_transactions/{payment_account_transaction_id}',
            path: new UriParams(['payment_account_transaction_id' => $payment_account_transaction_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentAccountTransactionSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
