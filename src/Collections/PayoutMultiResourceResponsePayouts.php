<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Payout;
use \TypedArray\TypedCollection;

final class PayoutMultiResourceResponsePayouts extends TypedCollection
{
    protected Payout $type;
}
