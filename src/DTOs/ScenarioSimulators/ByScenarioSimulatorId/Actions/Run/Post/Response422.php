<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\ScenarioSimulators\ByScenarioSimulatorId\Actions\Run\Post;

use \GoCardlessSDK\DTOs\Error;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response422 extends DTO
{
    #[Required]
    public Error $error;
}
