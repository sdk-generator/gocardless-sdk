<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetInstitutionsFromInstitutionResponse200, GetInstitutionsFromInstitutionResponse400,
    GetInstitutionsFromInstitutionResponse401, GetInstitutionsFromInstitutionResponse404,
    GetInstitutionsFromInstitutionResponse422, GetInstitutionsFromInstitutionResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\GetInstitutionsFromInstitutionQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BillingRequestsInstitutionsApi extends GoCardlessSDK
{
    public static function getByBillingRequestId(
        string $billing_request_id,
        GetInstitutionsFromInstitutionQuery $query,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): GetInstitutionsFromInstitutionResponse200 {
        /** @var GetInstitutionsFromInstitutionResponse200 $result */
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
            responses: [200 => GetInstitutionsFromInstitutionResponse200::class, 400 => GetInstitutionsFromInstitutionResponse400::class, 401 => GetInstitutionsFromInstitutionResponse401::class, 404 => GetInstitutionsFromInstitutionResponse404::class, 422 => GetInstitutionsFromInstitutionResponse422::class, 500 => GetInstitutionsFromInstitutionResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
