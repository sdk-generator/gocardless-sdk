<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CustomerNotifications\ByCustomerNotificationId\Actions\Handle;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Length(max: 0)]
    public stdClass $customer_notifications;
}
