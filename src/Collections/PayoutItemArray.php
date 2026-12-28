<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\PayoutItem;
use \TypedArray\TypedCollection;

final class PayoutItemArray extends TypedCollection
{
    protected PayoutItem $type;
}
