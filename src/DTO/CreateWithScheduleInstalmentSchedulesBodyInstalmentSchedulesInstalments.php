<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\CreateWithScheduleInstalmentSchedulesBodyInstalmentSchedulesInstalmentsAmounts;
use \GoCardlessSDK\Enums\MandatePdfSubscriptionFrequency;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateWithScheduleInstalmentSchedulesBodyInstalmentSchedulesInstalments extends DTO
{
    #[Required]
    public CreateWithScheduleInstalmentSchedulesBodyInstalmentSchedulesInstalmentsAmounts $amounts;

    #[Required]
    public int $interval;

    #[Required]
    public MandatePdfSubscriptionFrequency $interval_unit;

    public ?string $start_date;
}
