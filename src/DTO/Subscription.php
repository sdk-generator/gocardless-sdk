<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Collections\{SubscriptionUpcomingPayments, ValueMap};
use \GoCardlessSDK\Enums\{MandatePdfSubscriptionFrequency, SubscriptionMonth, SubscriptionStatus};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class Subscription extends DTO
{
    public int $amount;

    public ?int $app_fee;

    public ?int $count;

    public string $created_at;

    public string $currency;

    public ?int $day_of_month;

    public ?string $earliest_charge_date_after_resume;

    public ?string $end_date;

    public string $id;

    public int $interval;

    public MandatePdfSubscriptionFrequency $interval_unit;

    public SubscriptionLinks $links;

    public stdClass $metadata;

    public ?SubscriptionMonth $month;

    public ?string $name;

    public bool $parent_plan_paused;

    public ?string $payment_reference;

    public bool $retry_if_possible;

    public ?string $start_date;

    public SubscriptionStatus $status;

    public SubscriptionUpcomingPayments $upcoming_payments;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
