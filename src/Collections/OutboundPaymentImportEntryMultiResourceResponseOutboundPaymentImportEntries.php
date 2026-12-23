<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\OutboundPaymentImportEntry;
use \TypedArray\TypedCollection;

final class OutboundPaymentImportEntryMultiResourceResponseOutboundPaymentImportEntries extends TypedCollection
{
    protected OutboundPaymentImportEntry $type;
}
