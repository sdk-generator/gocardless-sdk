<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CreateWithDatesInstalmentSchedulesBody, CreateWithDatesInstalmentSchedulesResponse400,
    CreateWithDatesInstalmentSchedulesResponse401, CreateWithDatesInstalmentSchedulesResponse404,
    CreateWithDatesInstalmentSchedulesResponse422, CreateWithDatesInstalmentSchedulesResponse500,
    InstalmentScheduleSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InstalmentSchedulesCreateWithDatesApi extends GoCardlessSDK
{
    public static function post(
        CreateWithDatesInstalmentSchedulesBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): InstalmentScheduleSingleResourceResponse {
        /** @var InstalmentScheduleSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/instalment_schedules/create_with_dates',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => InstalmentScheduleSingleResourceResponse::class, 400 => CreateWithDatesInstalmentSchedulesResponse400::class, 401 => CreateWithDatesInstalmentSchedulesResponse401::class, 404 => CreateWithDatesInstalmentSchedulesResponse404::class, 422 => CreateWithDatesInstalmentSchedulesResponse422::class, 500 => CreateWithDatesInstalmentSchedulesResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
