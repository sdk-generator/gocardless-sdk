<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class BillingRequestInstalmentsWithDatesStringableItem extends DTO
{
    #[Required]
    public string|int $amount;

    #[Required, NullableField]
    public ?string $charge_date;

    public ?string $description;
}
