<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{BalanceBalanceType, BalanceCurrency};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class Balance extends DTO
{
    public int $amount;

    public BalanceBalanceType $balance_type;

    public BalanceCurrency $currency;

    public string $last_updated_at;

    public BalanceLinks $links;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
