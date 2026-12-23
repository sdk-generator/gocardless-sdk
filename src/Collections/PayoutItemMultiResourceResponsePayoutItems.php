<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\PayoutItem;
use \TypedArray\TypedCollection;

final class PayoutItemMultiResourceResponsePayoutItems extends TypedCollection
{
    protected PayoutItem $type;
}
