<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\BillingRequestActions\Item;
use \TypedArray\TypedCollection;

final class BillingRequestActions extends TypedCollection
{
    protected Item $type;
}
