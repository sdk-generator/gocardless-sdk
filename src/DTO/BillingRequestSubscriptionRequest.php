<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\{MandatePdfSubscriptionFrequency, SubscriptionMonth};
use \SDKRuntime\Models\DTO;

final class BillingRequestSubscriptionRequest extends DTO
{
    public int $amount;

    public ?int $app_fee;

    public ?int $count;

    public string $currency;

    public ?int $day_of_month;

    public int $interval;

    public MandatePdfSubscriptionFrequency $interval_unit;

    public BillingRequestSubscriptionRequestLinks $links;

    public stdClass $metadata;

    public ?SubscriptionMonth $month;

    public ?string $name;

    public ?string $payment_reference;

    public bool $retry_if_possible;

    public ?string $start_date;
}
