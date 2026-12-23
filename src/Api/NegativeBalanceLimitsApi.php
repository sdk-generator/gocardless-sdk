<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    ListNegativeBalanceLimitResponse400, ListNegativeBalanceLimitResponse401, ListNegativeBalanceLimitResponse404,
    ListNegativeBalanceLimitResponse422, ListNegativeBalanceLimitResponse500, NegativeBalanceLimitMultiResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListNegativeBalanceLimitQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class NegativeBalanceLimitsApi extends GoCardlessSDK
{
    public static function get(
        ?ListNegativeBalanceLimitQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): NegativeBalanceLimitMultiResourceResponse {
        /** @var NegativeBalanceLimitMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/negative_balance_limits',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => NegativeBalanceLimitMultiResourceResponse::class, 400 => ListNegativeBalanceLimitResponse400::class, 401 => ListNegativeBalanceLimitResponse401::class, 404 => ListNegativeBalanceLimitResponse404::class, 422 => ListNegativeBalanceLimitResponse422::class, 500 => ListNegativeBalanceLimitResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
