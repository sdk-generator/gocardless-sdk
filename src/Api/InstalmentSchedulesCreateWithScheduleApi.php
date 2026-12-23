<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateWithScheduleInstalmentSchedulesBody, CreateWithScheduleInstalmentSchedulesResponse400,
    CreateWithScheduleInstalmentSchedulesResponse401, CreateWithScheduleInstalmentSchedulesResponse404,
    CreateWithScheduleInstalmentSchedulesResponse422, CreateWithScheduleInstalmentSchedulesResponse500,
    InstalmentScheduleSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InstalmentSchedulesCreateWithScheduleApi extends GoCardlessSDK
{
    public static function post(
        CreateWithScheduleInstalmentSchedulesBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): InstalmentScheduleSingleResourceResponse {
        /** @var InstalmentScheduleSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/instalment_schedules/create_with_schedule',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => InstalmentScheduleSingleResourceResponse::class, 400 => CreateWithScheduleInstalmentSchedulesResponse400::class, 401 => CreateWithScheduleInstalmentSchedulesResponse401::class, 404 => CreateWithScheduleInstalmentSchedulesResponse404::class, 422 => CreateWithScheduleInstalmentSchedulesResponse422::class, 500 => CreateWithScheduleInstalmentSchedulesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
