<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class FundsAvailability extends DTO
{
    public bool $available;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
