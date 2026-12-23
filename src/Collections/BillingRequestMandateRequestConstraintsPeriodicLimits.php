<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\BillingRequestMandateRequestConstraints\PeriodicLimits\Item;
use \TypedArray\TypedCollection;

final class BillingRequestMandateRequestConstraintsPeriodicLimits extends TypedCollection
{
    protected Item $type;
}
