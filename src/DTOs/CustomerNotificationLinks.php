<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerNotificationLinks extends DTO
{
    #[Required]
    public string $customer;

    #[Required]
    public string $event;

    public string $mandate;

    public string $payment;

    public string $refund;

    public string $subscription;
}
