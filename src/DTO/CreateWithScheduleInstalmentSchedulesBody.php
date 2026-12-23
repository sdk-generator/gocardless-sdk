<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateWithScheduleInstalmentSchedulesBody extends DTO
{
    public CreateWithScheduleInstalmentSchedulesBodyInstalmentSchedules $instalment_schedules;
}
