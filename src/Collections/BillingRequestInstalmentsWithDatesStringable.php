<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\BillingRequestInstalmentsWithDatesStringableItem;
use \TypedArray\TypedCollection;

final class BillingRequestInstalmentsWithDatesStringable extends TypedCollection
{
    protected BillingRequestInstalmentsWithDatesStringableItem $type;
}
