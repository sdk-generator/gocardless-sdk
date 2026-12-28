<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\BillingRequestInstalmentsWithDates;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class BillingRequestInstalmentScheduleRequest extends DTO
{
    public ?int $app_fee;

    public string $currency;

    public ?BillingRequestInstalmentsWithDates $instalments_with_dates;

    public ?BillingRequestInstalmentsWithSchedule $instalments_with_schedule;

    public BillingRequestInstalmentScheduleRequestLinks $links;

    public stdClass $metadata;

    #[Length(min: 1, max: 100)]
    public string $name;

    public ?string $payment_reference;

    public bool $retry_if_possible;

    public int $total_amount;
}
