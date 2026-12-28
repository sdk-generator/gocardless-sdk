<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\PayoutItemTaxes;
use \GoCardlessSDK\Enums\PayoutItemType;
use \SDKRuntime\Attributes\Required;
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
}
