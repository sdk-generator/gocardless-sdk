<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CustomerBankAccountSingleResourceResponse, DisableCustomerBankAccountResponse400,
    DisableCustomerBankAccountResponse401, DisableCustomerBankAccountResponse404, DisableCustomerBankAccountResponse422,
    DisableCustomerBankAccountResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomerBankAccountsActionsDisableApi extends GoCardlessSDK
{
    public static function postByCustomerBankAccountId(
        string $customer_bank_account_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CustomerBankAccountSingleResourceResponse {
        /** @var CustomerBankAccountSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/customer_bank_accounts/{customer_bank_account_id}/actions/disable',
            path: new UriParams(['customer_bank_account_id' => $customer_bank_account_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CustomerBankAccountSingleResourceResponse::class, 400 => DisableCustomerBankAccountResponse400::class, 401 => DisableCustomerBankAccountResponse401::class, 404 => DisableCustomerBankAccountResponse404::class, 422 => DisableCustomerBankAccountResponse422::class, 500 => DisableCustomerBankAccountResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
