<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BillingRequestInstalmentsWithScheduleStringable\Amounts;
use \GoCardlessSDK\Enums\SubscriptionIntervalUnit;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingRequestInstalmentsWithScheduleStringable extends DTO
{
    #[Required]
    public Amounts $amounts;

    #[Required]
    public int $interval;

    #[Required]
    public SubscriptionIntervalUnit $interval_unit;

    public ?string $start_date;
}
