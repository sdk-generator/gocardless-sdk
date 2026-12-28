<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Enums\{EventDetailsOrigin, EventDetailsScheme};
use \SDKRuntime\Models\DTO;

final class EventDetails extends DTO
{
    public string $bank_account_id;

    public string $cause;

    public string $currency;

    public string $description;

    public int $item_count;

    public string $not_retried_reason;

    public EventDetailsOrigin $origin;

    public string $property;

    public string $reason_code;

    public ?EventDetailsScheme $scheme;

    public bool $will_attempt_retry;
}
