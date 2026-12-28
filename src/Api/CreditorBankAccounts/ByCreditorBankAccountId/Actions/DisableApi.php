<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\CreditorBankAccounts\ByCreditorBankAccountId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\CreditorBankAccountSingleResourceResponse;
use \GoCardlessSDK\DTOs\CreditorBankAccounts\ByCreditorBankAccountId\Actions\Disable\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\CreditorBankAccounts\ByCreditorBankAccountId\Actions\Disable\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DisableApi extends GoCardlessSDK
{
    public static function postByCreditorBankAccountId(
        string $creditor_bank_account_id,
        Post $headers = new Post(),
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
            responses: [200 => CreditorBankAccountSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
