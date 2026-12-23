<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\MandateImportEntry;
use \TypedArray\TypedCollection;

final class MandateImportEntryMultiResourceResponseMandateImportEntries extends TypedCollection
{
    protected MandateImportEntry $type;
}
