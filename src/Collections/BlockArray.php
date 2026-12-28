<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Block;
use \TypedArray\TypedCollection;

final class BlockArray extends TypedCollection
{
    protected Block $type;
}
