<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    BalanceMultiResourceResponse, ListBalanceResponse400, ListBalanceResponse401, ListBalanceResponse404,
    ListBalanceResponse422, ListBalanceResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListBalanceQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BalancesApi extends GoCardlessSDK
{
    public static function get(
        ListBalanceQuery $query,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): BalanceMultiResourceResponse {
        /** @var BalanceMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/balances',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BalanceMultiResourceResponse::class, 400 => ListBalanceResponse400::class, 401 => ListBalanceResponse401::class, 404 => ListBalanceResponse404::class, 422 => ListBalanceResponse422::class, 500 => ListBalanceResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
