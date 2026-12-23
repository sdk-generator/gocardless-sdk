<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateWithDatesInstalmentSchedulesBody extends DTO
{
    public CreateWithDatesInstalmentSchedulesBodyInstalmentSchedules $instalment_schedules;
}
