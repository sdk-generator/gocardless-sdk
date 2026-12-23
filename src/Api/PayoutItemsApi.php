<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\PayoutItemMultiResourceResponse;
use \GoCardlessSDK\DTOs\PayoutItems\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListPayoutItemQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PayoutItemsApi extends GoCardlessSDK
{
    public static function get(
        ListPayoutItemQuery $query,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): PayoutItemMultiResourceResponse {
        /** @var PayoutItemMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/payout_items',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PayoutItemMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
