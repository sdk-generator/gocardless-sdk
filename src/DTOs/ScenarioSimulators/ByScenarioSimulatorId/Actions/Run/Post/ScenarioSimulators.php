<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\ScenarioSimulators\ByScenarioSimulatorId\Actions\Run\Post;

use \GoCardlessSDK\DTOs\ScenarioSimulators\ByScenarioSimulatorId\Actions\Run\Post\ScenarioSimulators\Links;
use \SDKRuntime\Models\DTO;

final class ScenarioSimulators extends DTO
{
    public Links $links;
}
