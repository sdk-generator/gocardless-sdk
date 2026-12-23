<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithSchedule\Post\InstalmentSchedules;

use \GoCardlessSDK\Collections\CreateWithScheduleInstalmentSchedulesBodyInstalmentSchedulesInstalmentsAmounts;
use \GoCardlessSDK\Enums\SubscriptionIntervalUnit;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Instalments extends DTO
{
    #[Required]
    public CreateWithScheduleInstalmentSchedulesBodyInstalmentSchedulesInstalmentsAmounts $amounts;

    #[Required]
    public int $interval;

    #[Required]
    public SubscriptionIntervalUnit $interval_unit;

    public ?string $start_date;
}
