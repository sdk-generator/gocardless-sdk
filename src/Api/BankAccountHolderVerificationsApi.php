<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BankAccountHolderVerificationSingleResourceResponse;
use \GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post;
use \GoCardlessSDK\DTOs\BankAccountHolderVerifications\ByBankAccountHolderVerificationId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\BankAccountHolderVerifications\Post as BankAccountHolderVerificationsPost;
use \GoCardlessSDK\Headers\BankAccountHolderVerifications\ByBankAccountHolderVerificationId\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BankAccountHolderVerificationsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        BankAccountHolderVerificationsPost $headers = new BankAccountHolderVerificationsPost(),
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
            responses: [201 => BankAccountHolderVerificationSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByBankAccountHolderVerificationId(
        string $bank_account_holder_verification_id,
        Get $headers = new Get(),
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
            responses: [200 => BankAccountHolderVerificationSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
