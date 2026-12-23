<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class BillingRequestInstalmentsWithDatesItem extends DTO
{
    #[Required]
    public int $amount;

    #[Required, NullableField]
    public ?string $charge_date;

    public ?string $description;
}
