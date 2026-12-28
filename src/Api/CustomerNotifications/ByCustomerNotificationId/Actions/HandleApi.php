<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\CustomerNotifications\ByCustomerNotificationId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\CustomerNotificationSingleResourceResponse;
use \GoCardlessSDK\DTOs\CustomerNotifications\ByCustomerNotificationId\Actions\Handle\Post;
use \GoCardlessSDK\DTOs\CustomerNotifications\ByCustomerNotificationId\Actions\Handle\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\CustomerNotifications\ByCustomerNotificationId\Actions\Handle\Post as HandlePost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class HandleApi extends GoCardlessSDK
{
    public static function postByCustomerNotificationId(
        string $customer_notification_id,
        Post|null $body = null,
        HandlePost $headers = new HandlePost(),
        ?Connector $connector = null,
    ): CustomerNotificationSingleResourceResponse {
        /** @var CustomerNotificationSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/customer_notifications/{customer_notification_id}/actions/handle',
            path: new UriParams(['customer_notification_id' => $customer_notification_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CustomerNotificationSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
