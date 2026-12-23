<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SubscriptionUpcomingPaymentsItem extends DTO
{
    public int $amount;

    public string $charge_date;
}
