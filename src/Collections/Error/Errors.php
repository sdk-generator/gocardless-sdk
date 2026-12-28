<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\Error;

use \GoCardlessSDK\DTOs\Error\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
