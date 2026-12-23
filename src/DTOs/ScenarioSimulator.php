<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class ScenarioSimulator extends DTO
{
    #[Required]
    public string $id;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
