<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreditorBankAccountSingleResourceResponse, DisableCreditorBankAccountResponse400,
    DisableCreditorBankAccountResponse401, DisableCreditorBankAccountResponse404, DisableCreditorBankAccountResponse422,
    DisableCreditorBankAccountResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CreditorBankAccountsActionsDisableApi extends GoCardlessSDK
{
    public static function postByCreditorBankAccountId(
        string $creditor_bank_account_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): CreditorBankAccountSingleResourceResponse {
        /** @var CreditorBankAccountSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/creditor_bank_accounts/{creditor_bank_account_id}/actions/disable',
            path: new UriParams(['creditor_bank_account_id' => $creditor_bank_account_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CreditorBankAccountSingleResourceResponse::class, 400 => DisableCreditorBankAccountResponse400::class, 401 => DisableCreditorBankAccountResponse401::class, 404 => DisableCreditorBankAccountResponse404::class, 422 => DisableCreditorBankAccountResponse422::class, 500 => DisableCreditorBankAccountResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
