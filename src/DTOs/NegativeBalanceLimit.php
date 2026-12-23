<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\NegativeBalanceLimitCurrency;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class NegativeBalanceLimit extends DTO
{
    #[Required]
    public int $balance_limit;

    #[Required]
    public string $created_at;

    #[Required]
    public NegativeBalanceLimitCurrency $currency;

    #[Required]
    public string $id;

    #[Required]
    public NegativeBalanceLimitLinks $links;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
