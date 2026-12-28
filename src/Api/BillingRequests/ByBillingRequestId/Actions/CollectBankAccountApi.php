<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\BillingRequests\ByBillingRequestId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BillingRequestSingleResourceResponse;
use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\CollectBankAccount\Post;
use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\CollectBankAccount\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\BillingRequests\ByBillingRequestId\Actions\CollectBankAccount\Post as CollectBankAccountPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CollectBankAccountApi extends GoCardlessSDK
{
    public static function postByBillingRequestId(
        string $billing_request_id,
        Post|null $body = null,
        CollectBankAccountPost $headers = new CollectBankAccountPost(),
        ?Connector $connector = null,
    ): BillingRequestSingleResourceResponse {
        /** @var BillingRequestSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests/{billing_request_id}/actions/collect_bank_account',
            path: new UriParams(['billing_request_id' => $billing_request_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
