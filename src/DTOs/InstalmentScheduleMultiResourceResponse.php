<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\InstalmentScheduleArray;
use \SDKRuntime\Models\DTO;

final class InstalmentScheduleMultiResourceResponse extends DTO
{
    public InstalmentScheduleArray $instalment_schedules;

    public InstalmentSchedulePaginationMeta $meta;
}
