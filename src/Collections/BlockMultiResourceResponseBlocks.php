<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Block;
use \TypedArray\TypedCollection;

final class BlockMultiResourceResponseBlocks extends TypedCollection
{
    protected Block $type;
}
