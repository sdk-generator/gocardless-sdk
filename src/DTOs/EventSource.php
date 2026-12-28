<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Enums\EventSourceType;
use \SDKRuntime\Models\DTO;

final class EventSource extends DTO
{
    public string $name;

    public EventSourceType $type;
}
