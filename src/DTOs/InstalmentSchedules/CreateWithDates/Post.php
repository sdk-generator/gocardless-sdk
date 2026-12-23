<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithDates;

use \GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithDates\Post\InstalmentSchedules;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public InstalmentSchedules $instalment_schedules;
}
