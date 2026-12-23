<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\BalanceMultiResourceResponseBalancesItem;
use \TypedArray\TypedCollection;

final class BalanceMultiResourceResponseBalances extends TypedCollection
{
    protected BalanceMultiResourceResponseBalancesItem $type;
}
