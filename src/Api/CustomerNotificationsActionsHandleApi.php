<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    CustomerNotificationSingleResourceResponse, HandleCustomerNotificationBody, HandleCustomerNotificationResponse400,
    HandleCustomerNotificationResponse401, HandleCustomerNotificationResponse404, HandleCustomerNotificationResponse422,
    HandleCustomerNotificationResponse500
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomerNotificationsActionsHandleApi extends GoCardlessSDK
{
    public static function postByCustomerNotificationId(
        string $customer_notification_id,
        HandleCustomerNotificationBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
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
            responses: [200 => CustomerNotificationSingleResourceResponse::class, 400 => HandleCustomerNotificationResponse400::class, 401 => HandleCustomerNotificationResponse401::class, 404 => HandleCustomerNotificationResponse404::class, 422 => HandleCustomerNotificationResponse422::class, 500 => HandleCustomerNotificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
