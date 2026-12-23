<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\OutboundPaymentImports\Post\OutboundPaymentImports\EntryItems\Item;
use \TypedArray\TypedCollection;

final class CreateOutboundPaymentImportBodyOutboundPaymentImportsEntryItems extends TypedCollection
{
    protected Item $type;
}
