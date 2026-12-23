<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestMandateRequestConstraints\PeriodicLimits;

use \GoCardlessSDK\Enums\{Alignment, Period};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Alignment $alignment;

    public ?int $max_payments;

    public ?int $max_total_amount;

    public Period $period;
}
