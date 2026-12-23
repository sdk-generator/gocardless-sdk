<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetPaymentAccountsResponse400, GetPaymentAccountsResponse401, GetPaymentAccountsResponse404,
    GetPaymentAccountsResponse422, GetPaymentAccountsResponse500, ListPaymentAccountResponse400,
    ListPaymentAccountResponse401, ListPaymentAccountResponse404, ListPaymentAccountResponse422,
    ListPaymentAccountResponse500, PaymentAccountMultiResourceResponse, PaymentAccountSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\AfterBeforeLimitQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PaymentAccountsApi extends GoCardlessSDK
{
    public static function get(
        ?AfterBeforeLimitQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => PaymentAccountMultiResourceResponse::class, 400 => ListPaymentAccountResponse400::class, 401 => ListPaymentAccountResponse401::class, 404 => ListPaymentAccountResponse404::class, 422 => ListPaymentAccountResponse422::class, 500 => ListPaymentAccountResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByPaymentAccountId(
        string $payment_account_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => PaymentAccountSingleResourceResponse::class, 400 => GetPaymentAccountsResponse400::class, 401 => GetPaymentAccountsResponse401::class, 404 => GetPaymentAccountsResponse404::class, 422 => GetPaymentAccountsResponse422::class, 500 => GetPaymentAccountsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
