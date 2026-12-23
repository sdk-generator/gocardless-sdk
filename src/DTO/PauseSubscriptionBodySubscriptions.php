<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PauseSubscriptionBodySubscriptions extends DTO
{
    public stdClass $metadata;

    public ?int $pause_cycles;
}
