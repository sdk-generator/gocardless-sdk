<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\OutboundPaymentStatsResponse;
use \GoCardlessSDK\DTOs\OutboundPayments\Stats\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OutboundPaymentsStatsApi extends GoCardlessSDK
{
    public static function get(
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): OutboundPaymentStatsResponse {
        /** @var OutboundPaymentStatsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/outbound_payments/stats',
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => OutboundPaymentStatsResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
