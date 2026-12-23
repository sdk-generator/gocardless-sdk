<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\InstalmentScheduleMultiResourceResponseInstalmentSchedules;
use \SDKRuntime\Models\DTO;

final class InstalmentScheduleMultiResourceResponse extends DTO
{
    public InstalmentScheduleMultiResourceResponseInstalmentSchedules $instalment_schedules;

    public InstalmentSchedulePaginationMeta $meta;
}
