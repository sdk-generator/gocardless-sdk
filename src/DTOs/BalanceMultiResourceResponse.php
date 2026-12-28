<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BalanceMultiResourceResponse\Balances;
use \SDKRuntime\Models\DTO;

final class BalanceMultiResourceResponse extends DTO
{
    public Balances $balances;

    public BalancePaginationMeta $meta;
}
