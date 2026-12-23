<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BankAccountDetailSingleResourceResponse, GetBankAccountDetailsResponse400, GetBankAccountDetailsResponse401,
    GetBankAccountDetailsResponse404, GetBankAccountDetailsResponse422, GetBankAccountDetailsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BankAccountDetailsApi extends GoCardlessSDK
{
    public static function getByCustomerBankAccountId(
        string $customer_bank_account_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BankAccountDetailSingleResourceResponse {
        /** @var BankAccountDetailSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/bank_account_details/{customer_bank_account_id}',
            path: new UriParams(['customer_bank_account_id' => $customer_bank_account_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BankAccountDetailSingleResourceResponse::class, 400 => GetBankAccountDetailsResponse400::class, 401 => GetBankAccountDetailsResponse401::class, 404 => GetBankAccountDetailsResponse404::class, 422 => GetBankAccountDetailsResponse422::class, 500 => GetBankAccountDetailsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
