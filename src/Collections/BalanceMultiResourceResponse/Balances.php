<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\BalanceMultiResourceResponse;

use \GoCardlessSDK\DTOs\BalanceMultiResourceResponse\Balances\Item;
use \TypedArray\TypedCollection;

final class Balances extends TypedCollection
{
    protected Item $type;
}
