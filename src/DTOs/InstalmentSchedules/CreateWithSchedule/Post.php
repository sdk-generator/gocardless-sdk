<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithSchedule;

use \GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithSchedule\Post\InstalmentSchedules;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public InstalmentSchedules $instalment_schedules;
}
