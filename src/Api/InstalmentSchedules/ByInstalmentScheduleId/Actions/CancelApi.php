<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\InstalmentSchedules\ByInstalmentScheduleId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\InstalmentScheduleSingleResourceResponse;
use \GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId\Actions\Cancel\Post;
use \GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId\Actions\Cancel\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\InstalmentSchedules\ByInstalmentScheduleId\Actions\Cancel\Post as CancelPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CancelApi extends GoCardlessSDK
{
    public static function postByInstalmentScheduleId(
        string $instalment_schedule_id,
        Post|null $body = null,
        CancelPost $headers = new CancelPost(),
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
            responses: [200 => InstalmentScheduleSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
