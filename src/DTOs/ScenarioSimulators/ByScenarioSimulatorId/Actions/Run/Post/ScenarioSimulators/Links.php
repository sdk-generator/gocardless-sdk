<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\ScenarioSimulators\ByScenarioSimulatorId\Actions\Run\Post\ScenarioSimulators;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    #[Required]
    public string $resource;
}
