<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateInstalmentSchedulesBody extends DTO
{
    public UpdateInstalmentSchedulesBodyInstalmentSchedules $instalment_schedules;
}
