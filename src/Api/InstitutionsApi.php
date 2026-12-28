<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\InstitutionMultiResourceResponse;
use \GoCardlessSDK\DTOs\Institutions\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\Institutions\Get as InstitutionsGet;
use \GoCardlessSDK\Query\Institutions\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InstitutionsApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        InstitutionsGet $headers = new InstitutionsGet(),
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
            responses: [200 => InstitutionMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
