<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BillingRequestFlowSingleResourceResponse;
use \GoCardlessSDK\DTOs\BillingRequestFlows\Post;
use \GoCardlessSDK\DTOs\BillingRequestFlows\Post\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\BillingRequestFlows\Post as BillingRequestFlowsPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BillingRequestFlowsApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        BillingRequestFlowsPost $headers = new BillingRequestFlowsPost(),
        ?Connector $connector = null,
    ): BillingRequestFlowSingleResourceResponse {
        /** @var BillingRequestFlowSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_request_flows',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => BillingRequestFlowSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
