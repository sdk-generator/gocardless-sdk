<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\BalanceMultiResourceResponseBalances;
use \SDKRuntime\Models\DTO;

final class BalanceMultiResourceResponse extends DTO
{
    public BalanceMultiResourceResponseBalances $balances;

    public BalancePaginationMeta $meta;
}
