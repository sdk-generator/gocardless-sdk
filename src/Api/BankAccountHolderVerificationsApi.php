<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BankAccountHolderVerificationSingleResourceResponse, CreateBankAccountHolderVerificationBody,
    CreateBankAccountHolderVerificationResponse400, CreateBankAccountHolderVerificationResponse401,
    CreateBankAccountHolderVerificationResponse404, CreateBankAccountHolderVerificationResponse422,
    CreateBankAccountHolderVerificationResponse500, GetBankAccountHolderVerificationsResponse400,
    GetBankAccountHolderVerificationsResponse401, GetBankAccountHolderVerificationsResponse404,
    GetBankAccountHolderVerificationsResponse422, GetBankAccountHolderVerificationsResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BankAccountHolderVerificationsApi extends GoCardlessSDK
{
    public static function post(
        CreateBankAccountHolderVerificationBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BankAccountHolderVerificationSingleResourceResponse {
        /** @var BankAccountHolderVerificationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/bank_account_holder_verifications',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BankAccountHolderVerificationSingleResourceResponse::class, 400 => CreateBankAccountHolderVerificationResponse400::class, 401 => CreateBankAccountHolderVerificationResponse401::class, 404 => CreateBankAccountHolderVerificationResponse404::class, 422 => CreateBankAccountHolderVerificationResponse422::class, 500 => CreateBankAccountHolderVerificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBankAccountHolderVerificationId(
        string $bank_account_holder_verification_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BankAccountHolderVerificationSingleResourceResponse {
        /** @var BankAccountHolderVerificationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/bank_account_holder_verifications/{bank_account_holder_verification_id}',
            path: new UriParams(['bank_account_holder_verification_id' => $bank_account_holder_verification_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BankAccountHolderVerificationSingleResourceResponse::class, 400 => GetBankAccountHolderVerificationsResponse400::class, 401 => GetBankAccountHolderVerificationsResponse401::class, 404 => GetBankAccountHolderVerificationsResponse404::class, 422 => GetBankAccountHolderVerificationsResponse422::class, 500 => GetBankAccountHolderVerificationsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
