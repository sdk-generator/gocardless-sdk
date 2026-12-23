<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class TaxRate extends DTO
{
    #[Required, NullableField]
    public ?string $end_date;

    #[Required]
    public string $id;

    #[Required]
    public string $jurisdiction;

    #[Required]
    public string $percentage;

    #[Required]
    public string $start_date;

    #[Required]
    public string $type;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
