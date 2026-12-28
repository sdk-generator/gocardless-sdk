<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\BillingRequestInstalmentsWithDatesStringable\Item;
use \TypedArray\TypedCollection;

final class BillingRequestInstalmentsWithDatesStringable extends TypedCollection
{
    protected Item $type;
}
