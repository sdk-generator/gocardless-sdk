<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InstalmentScheduleSingleResourceResponse extends DTO
{
    public InstalmentSchedule $instalment_schedules;
}
