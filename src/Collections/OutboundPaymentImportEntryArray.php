<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\OutboundPaymentImportEntry;
use \TypedArray\TypedCollection;

final class OutboundPaymentImportEntryArray extends TypedCollection
{
    protected OutboundPaymentImportEntry $type;
}
