<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\{PayoutItemTaxes, ValueMap};
use \GoCardlessSDK\Enums\PayoutItemType;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class PayoutItem extends DTO
{
    #[Required]
    public string $amount;

    #[Required]
    public PayoutItemLinks $links;

    #[Required]
    public PayoutItemTaxes $taxes;

    #[Required]
    public PayoutItemType $type;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
