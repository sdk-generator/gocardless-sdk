<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Payout;
use \TypedArray\TypedCollection;

final class PayoutArray extends TypedCollection
{
    protected Payout $type;
}
