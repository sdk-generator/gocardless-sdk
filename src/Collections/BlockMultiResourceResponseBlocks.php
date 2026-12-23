<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Block;
use \TypedArray\TypedCollection;

final class BlockMultiResourceResponseBlocks extends TypedCollection
{
    protected Block $type;
}
