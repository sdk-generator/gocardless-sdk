<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithDates\Post\InstalmentSchedules\Instalments\Item;
use \TypedArray\TypedCollection;

final class CreateWithDatesInstalmentSchedulesBodyInstalmentSchedulesInstalments extends TypedCollection
{
    protected Item $type;
}
