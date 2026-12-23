<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    InstitutionMultiResourceResponse, ListInstitutionResponse400, ListInstitutionResponse401,
    ListInstitutionResponse404, ListInstitutionResponse422, ListInstitutionResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListInstitutionQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InstitutionsApi extends GoCardlessSDK
{
    public static function get(
        ?ListInstitutionQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): InstitutionMultiResourceResponse {
        /** @var InstitutionMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/institutions',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => InstitutionMultiResourceResponse::class, 400 => ListInstitutionResponse400::class, 401 => ListInstitutionResponse401::class, 404 => ListInstitutionResponse404::class, 422 => ListInstitutionResponse422::class, 500 => ListInstitutionResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
