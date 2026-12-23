<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\CreateOutboundPaymentImportBodyOutboundPaymentImportsEntryItemsItem;
use \TypedArray\TypedCollection;

final class CreateOutboundPaymentImportBodyOutboundPaymentImportsEntryItems extends TypedCollection
{
    protected CreateOutboundPaymentImportBodyOutboundPaymentImportsEntryItemsItem $type;
}
