<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\ScenarioSimulators\ByScenarioSimulatorId\Actions\Run;

use \GoCardlessSDK\DTOs\ScenarioSimulators\ByScenarioSimulatorId\Actions\Run\Post\ScenarioSimulators;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public ScenarioSimulators $scenario_simulators;
}
