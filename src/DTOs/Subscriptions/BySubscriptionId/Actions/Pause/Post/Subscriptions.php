<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Actions\Pause\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Subscriptions extends DTO
{
    public stdClass $metadata;

    public ?int $pause_cycles;
}
