<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CustomerNotificationSingleResourceResponse extends DTO
{
    public CustomerNotification $customer_notifications;
}
