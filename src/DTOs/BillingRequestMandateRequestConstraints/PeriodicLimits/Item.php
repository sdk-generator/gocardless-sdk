<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestMandateRequestConstraints\PeriodicLimits;

use \GoCardlessSDK\Enums\BillingRequestMandateRequestConstraints\PeriodicLimits\{ItemAlignment, ItemPeriod};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ItemAlignment $alignment;

    public ?int $max_payments;

    public ?int $max_total_amount;

    public ItemPeriod $period;
}
