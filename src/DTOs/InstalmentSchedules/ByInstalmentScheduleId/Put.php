<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId;

use \GoCardlessSDK\DTOs\InstalmentSchedules\ByInstalmentScheduleId\Put\InstalmentSchedules;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public InstalmentSchedules $instalment_schedules;
}
