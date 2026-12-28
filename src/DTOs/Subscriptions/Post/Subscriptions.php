<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Subscriptions\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\Subscriptions\Post\Subscriptions\Links;
use \GoCardlessSDK\Enums\{SubscriptionIntervalUnit, SubscriptionMonth};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Subscriptions extends DTO
{
    #[Required]
    public string|int $amount;

    public string|int|null $app_fee;

    public string|int|null $count;

    #[Required]
    public string $currency;

    public string|int|null $day_of_month;

    public ?string $end_date;

    public string|int $interval;

    #[Required]
    public SubscriptionIntervalUnit $interval_unit;

    #[Required]
    public Links $links;

    public stdClass $metadata;

    public ?SubscriptionMonth $month;

    public ?string $name;

    public ?string $payment_reference;

    public bool $retry_if_possible;

    public ?string $start_date;
}
