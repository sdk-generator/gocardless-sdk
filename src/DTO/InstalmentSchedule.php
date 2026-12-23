<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{BalanceCurrency, InstalmentScheduleStatus};
use \SDKRuntime\Attributes\{AdditionalProperties, Length};
use \SDKRuntime\Models\DTO;

final class InstalmentSchedule extends DTO
{
    public string $created_at;

    public BalanceCurrency $currency;

    public string $id;

    public InstalmentScheduleLinks $links;

    public stdClass $metadata;

    #[Length(min: 1, max: 100)]
    public string $name;

    public stdClass $payment_errors;

    public InstalmentScheduleStatus $status;

    public int $total_amount;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
