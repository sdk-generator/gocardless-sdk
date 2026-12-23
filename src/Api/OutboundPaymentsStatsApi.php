<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    ListOutboundPaymentsStatsResponse400, ListOutboundPaymentsStatsResponse401, ListOutboundPaymentsStatsResponse404,
    ListOutboundPaymentsStatsResponse422, ListOutboundPaymentsStatsResponse500, OutboundPaymentStatsResponse
};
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
            responses: [200 => OutboundPaymentStatsResponse::class, 400 => ListOutboundPaymentsStatsResponse400::class, 401 => ListOutboundPaymentsStatsResponse401::class, 404 => ListOutboundPaymentsStatsResponse404::class, 422 => ListOutboundPaymentsStatsResponse422::class, 500 => ListOutboundPaymentsStatsResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
