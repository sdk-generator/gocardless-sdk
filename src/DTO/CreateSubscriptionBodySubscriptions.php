<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\{MandatePdfSubscriptionFrequency, SubscriptionMonth};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateSubscriptionBodySubscriptions extends DTO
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
    public MandatePdfSubscriptionFrequency $interval_unit;

    #[Required]
    public CreateSubscriptionBodySubscriptionsLinks $links;

    public stdClass $metadata;

    public ?SubscriptionMonth $month;

    public ?string $name;

    public ?string $payment_reference;

    public bool $retry_if_possible;

    public ?string $start_date;
}
