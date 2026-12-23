<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BalanceMultiResourceResponse\Balances;

use \GoCardlessSDK\DTOs\BalanceLinks;
use \GoCardlessSDK\Enums\{BalanceBalanceType, BalanceCurrency};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $amount;

    public BalanceBalanceType $balance_type;

    public BalanceCurrency $currency;

    public string $last_updated_at;

    public BalanceLinks $links;
}
