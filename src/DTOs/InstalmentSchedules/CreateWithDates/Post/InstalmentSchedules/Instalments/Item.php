<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\InstalmentSchedules\CreateWithDates\Post\InstalmentSchedules\Instalments;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string|int $amount;

    #[Required, NullableField]
    public ?string $charge_date;

    public ?string $description;
}
