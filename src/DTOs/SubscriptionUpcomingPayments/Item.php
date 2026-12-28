<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\SubscriptionUpcomingPayments;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $amount;

    public string $charge_date;
}
