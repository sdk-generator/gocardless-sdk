<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\{Alignment, MandatePeriod};
use \SDKRuntime\Models\DTO;

final class BillingRequestMandateRequestConstraintsPeriodicLimitsItem extends DTO
{
    public Alignment $alignment;

    public ?int $max_payments;

    public ?int $max_total_amount;

    public MandatePeriod $period;
}
