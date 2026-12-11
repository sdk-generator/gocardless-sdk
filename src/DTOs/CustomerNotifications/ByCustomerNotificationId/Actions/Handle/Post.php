<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CustomerNotifications\ByCustomerNotificationId\Actions\Handle;

final class Post extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'customer_notifications' => [
            'maxProperties' => 0,
        ],
    ];

    public \stdClass $customer_notifications {
        set {
            $this->assigning('customer_notifications', $value);
            $this->customer_notifications = $value;
        }
    }
}
