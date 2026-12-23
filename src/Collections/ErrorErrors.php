<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\ErrorErrorsItem;
use \TypedArray\TypedCollection;

final class ErrorErrors extends TypedCollection
{
    protected ErrorErrorsItem $type;
}
