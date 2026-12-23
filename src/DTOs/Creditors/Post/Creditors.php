<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Creditors\Post;

use \stdClass;
use \GoCardlessSDK\Enums\CreditorCreditorType;
use \SDKRuntime\Attributes\{NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"links":{"additionalProperties":false}}}')]
final class Creditors extends DTO
{
    public string $bank_reference_prefix;

    #[Required, NullableField]
    public ?string $country_code;

    #[Required, NullableField]
    public ?CreditorCreditorType $creditor_type;

    public stdClass $links;

    #[Required]
    public string $name;
}
