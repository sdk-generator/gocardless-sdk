<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Enums\Type;
use \SDKRuntime\Models\DTO;

final class EventSource extends DTO
{
    public string $name;

    public Type $type;
}
