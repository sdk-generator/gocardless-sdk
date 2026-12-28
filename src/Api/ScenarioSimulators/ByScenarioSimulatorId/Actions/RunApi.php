<?php
declare(strict_types=1);

namespace GoCardlessSDK\Api\ScenarioSimulators\ByScenarioSimulatorId\Actions;

use \UnexpectedValueException;
use \GoCardlessSDK\GoCardlessSDK;
use \GoCardlessSDK\DTOs\ScenarioSimulatorSingleResourceResponse;
use \GoCardlessSDK\DTOs\ScenarioSimulators\ByScenarioSimulatorId\Actions\Run\Post;
use \GoCardlessSDK\DTOs\ScenarioSimulators\ByScenarioSimulatorId\Actions\Run\Post\{
    Response400, Response401, Response404, Response422, Response500
};
use \GoCardlessSDK\Headers\ScenarioSimulators\ByScenarioSimulatorId\Actions\Run\Post as RunPost;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RunApi extends GoCardlessSDK
{
    public static function postByScenarioSimulatorId(
        string $scenario_simulator_id,
        Post|null $body = null,
        RunPost $headers = new RunPost(),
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
            responses: [200 => ScenarioSimulatorSingleResourceResponse::class, 400 => Response400::class, 401 => Response401::class, 404 => Response404::class, 422 => Response422::class, 500 => Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
