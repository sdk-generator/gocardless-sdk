<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\InstalmentSchedules\CreateWithDates\Post\InstalmentSchedules;

use \GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithDates\Post\InstalmentSchedules\Instalments\Item;
use \TypedArray\TypedCollection;

final class Instalments extends TypedCollection
{
    protected Item $type;
}
