<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\BillingRequestActionsItem;
use \TypedArray\TypedCollection;

final class BillingRequestActions extends TypedCollection
{
    protected BillingRequestActionsItem $type;
}
