<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\InstalmentSchedule;
use \TypedArray\TypedCollection;

final class EventLinkedInstalmentSchedules extends TypedCollection
{
    protected InstalmentSchedule $type;
}
