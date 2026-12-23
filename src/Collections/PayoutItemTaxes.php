<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\PayoutItemTaxes\Item;
use \TypedArray\TypedCollection;

final class PayoutItemTaxes extends TypedCollection
{
    protected Item $type;
}
