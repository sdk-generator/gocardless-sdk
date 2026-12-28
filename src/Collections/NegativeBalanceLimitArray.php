<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\NegativeBalanceLimit;
use \TypedArray\TypedCollection;

final class NegativeBalanceLimitArray extends TypedCollection
{
    protected NegativeBalanceLimit $type;
}
