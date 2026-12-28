<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\InstalmentSchedules;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\InstalmentScheduleSingleResourceResponse;
use \GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithDates\Post;
use \GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithDates\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\InstalmentSchedules\CreateWithDates\Post as CreateWithDatesPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CreateWithDatesApi extends GoCardlessSDK
{
    public static function post(
        Post|null $body = null,
        CreateWithDatesPost $headers = new CreateWithDatesPost(),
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
            responses: [201 => InstalmentScheduleSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
