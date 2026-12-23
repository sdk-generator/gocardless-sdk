<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BankAccountHolderVerificationSingleResourceResponse;
use \GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post;
use \GoCardlessSDK\DTOs\BankAccountHolderVerifications\ByBankAccountHolderVerificationId\Get\{
    Response400 as Response4002, Response401 as Response4012, Response404 as Response4042, Response422 as Response4222,
    Response500 as Response5002
};
use \GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BankAccountHolderVerificationsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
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
            responses: [201 => BankAccountHolderVerificationSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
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
            responses: [200 => BankAccountHolderVerificationSingleResourceResponse::class, 400 => Response4002::class, 401 => Response4012::class, 404 => Response4042::class, 422 => Response4222::class, 500 => Response5002::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
