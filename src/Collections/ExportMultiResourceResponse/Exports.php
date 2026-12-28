<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\ExportMultiResourceResponse;

use \GoCardlessSDK\DTOs\ExportMultiResourceResponse\Exports\Item;
use \TypedArray\TypedCollection;

final class Exports extends TypedCollection
{
    protected Item $type;
}
