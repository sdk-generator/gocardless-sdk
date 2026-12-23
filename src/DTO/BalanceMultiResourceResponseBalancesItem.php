<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\{BalanceBalanceType, BalanceCurrency};
use \SDKRuntime\Models\DTO;

final class BalanceMultiResourceResponseBalancesItem extends DTO
{
    public int $amount;

    public BalanceBalanceType $balance_type;

    public BalanceCurrency $currency;

    public string $last_updated_at;

    public BalanceLinks $links;
}
