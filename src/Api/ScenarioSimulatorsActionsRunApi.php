<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTO\{
    RunScenarioSimulatorBody, RunScenarioSimulatorResponse400, RunScenarioSimulatorResponse401,
    RunScenarioSimulatorResponse404, RunScenarioSimulatorResponse422, RunScenarioSimulatorResponse500,
    ScenarioSimulatorSingleResourceResponse
};
use \GoCardlessSDK\Headers\GoCardlessVersionHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ScenarioSimulatorsActionsRunApi extends GoCardlessSDK
{
    public static function postByScenarioSimulatorId(
        string $scenario_simulator_id,
        RunScenarioSimulatorBody|null $body = null,
        GoCardlessVersionHeaders $headers = new GoCardlessVersionHeaders(),
        ?Connector $connector = null,
    ): ScenarioSimulatorSingleResourceResponse {
        /** @var ScenarioSimulatorSingleResourceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/scenario_simulators/{scenario_simulator_id}/actions/run',
            path: new UriParams(['scenario_simulator_id' => $scenario_simulator_id]),
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ScenarioSimulatorSingleResourceResponse::class, 400 => RunScenarioSimulatorResponse400::class, 401 => RunScenarioSimulatorResponse401::class, 404 => RunScenarioSimulatorResponse404::class, 422 => RunScenarioSimulatorResponse422::class, 500 => RunScenarioSimulatorResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
