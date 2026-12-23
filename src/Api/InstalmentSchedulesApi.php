<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    GetInstalmentSchedulesResponse400, GetInstalmentSchedulesResponse401, GetInstalmentSchedulesResponse404,
    GetInstalmentSchedulesResponse422, GetInstalmentSchedulesResponse500, InstalmentScheduleMultiResourceResponse,
    InstalmentScheduleSingleResourceResponse, ListInstalmentScheduleResponse400, ListInstalmentScheduleResponse401,
    ListInstalmentScheduleResponse404, ListInstalmentScheduleResponse422, ListInstalmentScheduleResponse500,
    UpdateInstalmentSchedulesBody, UpdateInstalmentSchedulesResponse400, UpdateInstalmentSchedulesResponse401,
    UpdateInstalmentSchedulesResponse404, UpdateInstalmentSchedulesResponse422, UpdateInstalmentSchedulesResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \GoCardlessSDK\Query\ListInstalmentScheduleQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class InstalmentSchedulesApi extends GoCardlessSDK
{
    public static function get(
        ?ListInstalmentScheduleQuery $query = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => InstalmentScheduleMultiResourceResponse::class, 400 => ListInstalmentScheduleResponse400::class, 401 => ListInstalmentScheduleResponse401::class, 404 => ListInstalmentScheduleResponse404::class, 422 => ListInstalmentScheduleResponse422::class, 500 => ListInstalmentScheduleResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByInstalmentScheduleId(
        string $instalment_schedule_id,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => InstalmentScheduleSingleResourceResponse::class, 400 => GetInstalmentSchedulesResponse400::class, 401 => GetInstalmentSchedulesResponse401::class, 404 => GetInstalmentSchedulesResponse404::class, 422 => GetInstalmentSchedulesResponse422::class, 500 => GetInstalmentSchedulesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByInstalmentScheduleId(
        string $instalment_schedule_id,
        UpdateInstalmentSchedulesBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => InstalmentScheduleSingleResourceResponse::class, 400 => UpdateInstalmentSchedulesResponse400::class, 401 => UpdateInstalmentSchedulesResponse401::class, 404 => UpdateInstalmentSchedulesResponse404::class, 422 => UpdateInstalmentSchedulesResponse422::class, 500 => UpdateInstalmentSchedulesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
