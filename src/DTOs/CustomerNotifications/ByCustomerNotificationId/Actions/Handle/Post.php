<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CustomerNotifications\ByCustomerNotificationId\Actions\Handle;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"customer_notifications":{"additionalProperties":false}}}')]
final class Post extends DTO
{
    public stdClass $customer_notifications;
}
