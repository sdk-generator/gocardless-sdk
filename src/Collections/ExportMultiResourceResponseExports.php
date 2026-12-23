<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\ExportMultiResourceResponseExportsItem;
use \TypedArray\TypedCollection;

final class ExportMultiResourceResponseExports extends TypedCollection
{
    protected ExportMultiResourceResponseExportsItem $type;
}
