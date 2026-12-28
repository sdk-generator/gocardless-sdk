<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\BillingRequests;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BillingRequestWithActionSingleResourceResponse;
use \GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post;
use \GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\BillingRequests\CreateWithActions\Post as CreateWithActionsPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CreateWithActionsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        CreateWithActionsPost $headers = new CreateWithActionsPost(),
        ?Connector $connector = null,
    ): BillingRequestWithActionSingleResourceResponse {
        /** @var BillingRequestWithActionSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_requests/create_with_actions',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BillingRequestWithActionSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
