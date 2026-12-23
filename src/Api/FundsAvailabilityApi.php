<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetFundsAvailabilityResponse200, GetFundsAvailabilityResponse400, GetFundsAvailabilityResponse401,
    GetFundsAvailabilityResponse404, GetFundsAvailabilityResponse422, GetFundsAvailabilityResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\GetFundsAvailabilityQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class FundsAvailabilityApi extends GoCardlessSDK
{
    public static function getByMandateId(
        string $mandate_id,
        ?GetFundsAvailabilityQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): GetFundsAvailabilityResponse200 {
        /** @var GetFundsAvailabilityResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/funds_availability/{mandate_id}',
            path: new UriParams(['mandate_id' => $mandate_id]),
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetFundsAvailabilityResponse200::class, 400 => GetFundsAvailabilityResponse400::class, 401 => GetFundsAvailabilityResponse401::class, 404 => GetFundsAvailabilityResponse404::class, 422 => GetFundsAvailabilityResponse422::class, 500 => GetFundsAvailabilityResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
