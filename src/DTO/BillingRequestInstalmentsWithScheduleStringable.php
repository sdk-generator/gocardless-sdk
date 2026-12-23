<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\BillingRequestInstalmentsWithScheduleStringableAmounts;
use \GoCardlessSDK\Enums\MandatePdfSubscriptionFrequency;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingRequestInstalmentsWithScheduleStringable extends DTO
{
    #[Required]
    public BillingRequestInstalmentsWithScheduleStringableAmounts $amounts;

    #[Required]
    public int $interval;

    #[Required]
    public MandatePdfSubscriptionFrequency $interval_unit;

    public ?string $start_date;
}
