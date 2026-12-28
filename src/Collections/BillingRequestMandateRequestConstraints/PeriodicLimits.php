<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequestMandateRequestConstraints;

use \GoCardlessSDK\DTOs\BillingRequestMandateRequestConstraints\PeriodicLimits\Item;
use \TypedArray\TypedCollection;

final class PeriodicLimits extends TypedCollection
{
    protected Item $type;
}
