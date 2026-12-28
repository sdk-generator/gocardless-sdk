<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Creditors\Post;

use \stdClass;
use \GoCardlessSDK\Enums\CreditorCreditorType;
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Creditors extends DTO
{
    public string $bank_reference_prefix;

    #[Required, NullableField]
    public ?string $country_code;

    #[Required, NullableField]
    public ?CreditorCreditorType $creditor_type;

    #[Length(max: 0)]
    public stdClass $links;

    #[Required]
    public string $name;
}
