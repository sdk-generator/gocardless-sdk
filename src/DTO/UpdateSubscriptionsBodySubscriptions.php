<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class UpdateSubscriptionsBodySubscriptions extends DTO
{
    public string|int $amount;

    public string|int|null $app_fee;

    public stdClass $metadata;

    public ?string $name;

    public ?string $payment_reference;

    public bool $retry_if_possible;
}
