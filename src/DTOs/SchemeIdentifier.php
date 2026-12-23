<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{SchemeIdentifierCurrency, SchemeIdentifierScheme, SchemeIdentifierStatus};
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class SchemeIdentifier extends DTO
{
    #[Required, NullableField]
    public ?string $address_line1;

    #[Required, NullableField]
    public ?string $address_line2;

    #[Required, NullableField]
    public ?string $address_line3;

    #[Required]
    public bool $can_specify_mandate_reference;

    #[Required, NullableField]
    public ?string $city;

    #[Required, NullableField]
    public ?string $country_code;

    #[Required]
    public string $created_at;

    #[Required]
    public SchemeIdentifierCurrency $currency;

    #[Required, NullableField]
    public ?string $email;

    #[Required]
    public string $id;

    #[Required]
    public int $minimum_advance_notice;

    #[Required]
    public string $name;

    #[Required, NullableField]
    public ?string $phone_number;

    #[Required, NullableField]
    public ?string $postal_code;

    #[Required, NullableField]
    public ?string $reference;

    #[Required, NullableField]
    public ?string $region;

    #[Required]
    public SchemeIdentifierScheme $scheme;

    #[Required]
    public SchemeIdentifierStatus $status;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
