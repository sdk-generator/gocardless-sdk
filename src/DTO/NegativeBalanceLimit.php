<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\BalanceCurrency;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class NegativeBalanceLimit extends DTO
{
    #[Required]
    public int $balance_limit;

    #[Required]
    public string $created_at;

    #[Required]
    public BalanceCurrency $currency;

    #[Required]
    public string $id;

    #[Required]
    public NegativeBalanceLimitLinks $links;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
