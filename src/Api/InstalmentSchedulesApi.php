<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\{InstalmentScheduleMultiResourceResponse, InstalmentScheduleSingleResourceResponse};
use \GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId\Put;
use \GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId\Get\{
    Response400 as GetResponse400, Response401 as GetResponse401, Response404 as GetResponse404, Response422 as
    GetResponse422, Response500 as GetResponse500
};
use \GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId\Put\{
    Response400 as PutResponse400, Response401 as PutResponse401, Response404 as PutResponse404, Response422 as
    PutResponse422, Response500 as PutResponse500
};
use \GoCardlessSDK\DTOs\InstalmentSchedules\Get\{Response400, Response401, Response404, Response422, Response500};
use \GoCardlessSDK\Headers\InstalmentSchedules\Get as InstalmentSchedulesGet;
use \GoCardlessSDK\Headers\InstalmentSchedules\ByInstalmentScheduleId\{
    Get as ByInstalmentScheduleIdGet, Put as ByInstalmentScheduleIdPut
};
use \GoCardlessSDK\Query\InstalmentSchedules\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class InstalmentSchedulesApi extends GoCardlessSDK
{
    public static function get(
        ?Get $query = null,
        InstalmentSchedulesGet $headers = new InstalmentSchedulesGet(),
        ?Connector $connector = null,
    ): InstalmentScheduleMultiResourceResponse {
        /** @var InstalmentScheduleMultiResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/instalment_schedules',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => InstalmentScheduleMultiResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByInstalmentScheduleId(
        string $instalment_schedule_id,
        ByInstalmentScheduleIdGet $headers = new ByInstalmentScheduleIdGet(),
        ?Connector $connector = null,
    ): InstalmentScheduleSingleResourceResponse {
        /** @var InstalmentScheduleSingleResourceResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/instalment_schedules/{instalment_schedule_id}',
            path: new UriParams(['instalment_schedule_id' => $instalment_schedule_id]),
            headers: $headers,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => InstalmentScheduleSingleResourceResponse::class, 400 => GetResponse400::class, 401 => GetResponse401::class, 404 => GetResponse404::class, 422 => GetResponse422::class, 500 => GetResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByInstalmentScheduleId(
        string $instalment_schedule_id,
        Put|null $body = null,
        ByInstalmentScheduleIdPut $headers = new ByInstalmentScheduleIdPut(),
        ?Connector $connector = null,
    ): InstalmentScheduleSingleResourceResponse {
        /** @var InstalmentScheduleSingleResourceResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/instalment_schedules/{instalment_schedule_id}',
            path: new UriParams(['instalment_schedule_id' => $instalment_schedule_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => InstalmentScheduleSingleResourceResponse::class, 400 => PutResponse400::class, 401 => PutResponse401::class, 404 => PutResponse404::class, 422 => PutResponse422::class, 500 => PutResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
