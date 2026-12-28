<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\BillingRequestInstalmentsWithDates\Item;
use \TypedArray\TypedCollection;

final class BillingRequestInstalmentsWithDates extends TypedCollection
{
    protected Item $type;
}
