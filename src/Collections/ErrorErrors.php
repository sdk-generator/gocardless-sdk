<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Error\Errors\Item;
use \TypedArray\TypedCollection;

final class ErrorErrors extends TypedCollection
{
    protected Item $type;
}
