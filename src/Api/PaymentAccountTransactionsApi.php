<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetPaymentAccountTransactionsResponse400, GetPaymentAccountTransactionsResponse401,
    GetPaymentAccountTransactionsResponse404, GetPaymentAccountTransactionsResponse422,
    GetPaymentAccountTransactionsResponse500, PaymentAccountTransactionSingleResourceResponse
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
            responses: [200 => PaymentAccountTransactionSingleResourceResponse::class, 400 => GetPaymentAccountTransactionsResponse400::class, 401 => GetPaymentAccountTransactionsResponse401::class, 404 => GetPaymentAccountTransactionsResponse404::class, 422 => GetPaymentAccountTransactionsResponse422::class, 500 => GetPaymentAccountTransactionsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
