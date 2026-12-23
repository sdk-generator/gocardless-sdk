<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetTransactionsFromPaymentAccountTransactionResponse400, GetTransactionsFromPaymentAccountTransactionResponse401,
    GetTransactionsFromPaymentAccountTransactionResponse404, GetTransactionsFromPaymentAccountTransactionResponse422,
    GetTransactionsFromPaymentAccountTransactionResponse500, PaymentAccountTransactionMultiResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\GetTransactionsFromPaymentAccountTransactionQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentAccountsTransactionsApi extends GoCardlessSDK
{
    public static function getByPaymentAccountTransactionId(
        string $payment_account_transaction_id,
        GetTransactionsFromPaymentAccountTransactionQuery $query,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => PaymentAccountTransactionMultiResourceResponse::class, 400 => GetTransactionsFromPaymentAccountTransactionResponse400::class, 401 => GetTransactionsFromPaymentAccountTransactionResponse401::class, 404 => GetTransactionsFromPaymentAccountTransactionResponse404::class, 422 => GetTransactionsFromPaymentAccountTransactionResponse422::class, 500 => GetTransactionsFromPaymentAccountTransactionResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
