<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\Post\BillingRequests;

use \stdClass;
use \GoCardlessSDK\Collections\BillingRequestInstalmentsWithDatesStringable;
use \GoCardlessSDK\DTOs\BillingRequestInstalmentsWithScheduleStringable;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class InstalmentScheduleRequest extends DTO
{
    public string|int|null $app_fee;

    public string $currency;

    public ?BillingRequestInstalmentsWithDatesStringable $instalments_with_dates;

    public ?BillingRequestInstalmentsWithScheduleStringable $instalments_with_schedule;

    public stdClass $metadata;

    #[Length(min: 1, max: 100)]
    public string $name;

    public ?string $payment_reference;

    public bool $retry_if_possible;

    public string|int $total_amount;
}
