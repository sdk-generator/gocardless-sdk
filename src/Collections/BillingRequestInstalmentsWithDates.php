<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\BillingRequestInstalmentsWithDatesItem;
use \TypedArray\TypedCollection;

final class BillingRequestInstalmentsWithDates extends TypedCollection
{
    protected BillingRequestInstalmentsWithDatesItem $type;
}
