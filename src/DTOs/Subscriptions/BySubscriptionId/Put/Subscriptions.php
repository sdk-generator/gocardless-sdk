<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Put;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Subscriptions extends DTO
{
    public string|int $amount;

    public string|int|null $app_fee;

    public stdClass $metadata;

    public ?string $name;

    public ?string $payment_reference;

    public bool $retry_if_possible;
}
