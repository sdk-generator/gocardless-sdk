<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CancelInstalmentScheduleBody, CancelInstalmentScheduleResponse400, CancelInstalmentScheduleResponse401,
    CancelInstalmentScheduleResponse404, CancelInstalmentScheduleResponse422, CancelInstalmentScheduleResponse500,
    InstalmentScheduleSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class InstalmentSchedulesActionsCancelApi extends GoCardlessSDK
{
    public static function postByInstalmentScheduleId(
        string $instalment_schedule_id,
        CancelInstalmentScheduleBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): InstalmentScheduleSingleResourceResponse {
        /** @var InstalmentScheduleSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/instalment_schedules/{instalment_schedule_id}/actions/cancel',
            path: new UriParams(['instalment_schedule_id' => $instalment_schedule_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => InstalmentScheduleSingleResourceResponse::class, 400 => CancelInstalmentScheduleResponse400::class, 401 => CancelInstalmentScheduleResponse401::class, 404 => CancelInstalmentScheduleResponse404::class, 422 => CancelInstalmentScheduleResponse422::class, 500 => CancelInstalmentScheduleResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
