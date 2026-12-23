<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\InstalmentSchedule;
use \TypedArray\TypedCollection;

final class InstalmentScheduleMultiResourceResponseInstalmentSchedules extends TypedCollection
{
    protected InstalmentSchedule $type;
}
