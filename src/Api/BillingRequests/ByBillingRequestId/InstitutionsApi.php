<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\BillingRequests\ByBillingRequestId;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Institutions\Get\{
    Response200, Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\BillingRequests\ByBillingRequestId\Institutions\Get as InstitutionsGet;
use \GoCardlessSDK\Query\BillingRequests\ByBillingRequestId\Institutions\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class InstitutionsApi extends GoCardlessSDK
{
    public static function getByBillingRequestId(
        string $billing_request_id,
        Get $query,
        InstitutionsGet $headers = new InstitutionsGet(),
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/billing_requests/{billing_request_id}/institutions',
            path: new UriParams(['billing_request_id' => $billing_request_id]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
