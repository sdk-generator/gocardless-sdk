<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class Logo extends DTO
{
    #[Required]
    public string $id;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
