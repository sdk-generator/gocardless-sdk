<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RunScenarioSimulatorBody extends DTO
{
    public RunScenarioSimulatorBodyScenarioSimulators $scenario_simulators;
}
