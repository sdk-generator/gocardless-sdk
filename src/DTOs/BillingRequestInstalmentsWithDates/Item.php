<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestInstalmentsWithDates;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    #[Required, NullableField]
    public ?string $charge_date;

    public ?string $description;
}
