<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BillingRequestFlowSingleResourceResponse;
use \GoCardlessSDK\DTOs\BillingRequestFlows\ByBillingRequestFlowId\Actions\Initialise\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestFlowsActionsInitialiseApi extends GoCardlessSDK
{
    public static function postByBillingRequestFlowId(
        string $billing_request_flow_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BillingRequestFlowSingleResourceResponse {
        /** @var BillingRequestFlowSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/billing_request_flows/{billing_request_flow_id}/actions/initialise',
            path: new UriParams(['billing_request_flow_id' => $billing_request_flow_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BillingRequestFlowSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
