<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\BalanceMultiResourceResponse\Balances\Item;
use \TypedArray\TypedCollection;

final class BalanceMultiResourceResponseBalances extends TypedCollection
{
    protected Item $type;
}
