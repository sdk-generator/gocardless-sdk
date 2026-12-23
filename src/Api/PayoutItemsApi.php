<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    ListPayoutItemResponse400, ListPayoutItemResponse401, ListPayoutItemResponse404, ListPayoutItemResponse422,
    ListPayoutItemResponse500, PayoutItemMultiResourceResponse
};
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
            responses: [200 => PayoutItemMultiResourceResponse::class, 400 => ListPayoutItemResponse400::class, 401 => ListPayoutItemResponse401::class, 404 => ListPayoutItemResponse404::class, 422 => ListPayoutItemResponse422::class, 500 => ListPayoutItemResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
