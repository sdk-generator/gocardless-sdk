<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\OutboundPaymentImports\Post\OutboundPaymentImports;

use \GoCardlessSDK\DTOs\OutboundPaymentImports\Post\OutboundPaymentImports\EntryItems\Item;
use \TypedArray\TypedCollection;

final class EntryItems extends TypedCollection
{
    protected Item $type;
}
