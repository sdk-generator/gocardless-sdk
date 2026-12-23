<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\{ValueMap, VerificationDetailDirectors};
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class VerificationDetail extends DTO
{
    #[Required]
    public string $address_line1;

    #[Required, NullableField]
    public ?string $address_line2;

    #[Required, NullableField]
    public ?string $address_line3;

    #[Required]
    public string $city;

    #[Required]
    public string $company_number;

    #[Required]
    public string $country_code;

    #[Required]
    public string $description;

    #[Required]
    public VerificationDetailDirectors $directors;

    #[Required]
    public VerificationDetailLinks $links;

    #[Required]
    public string $name;

    #[Required]
    public string $postal_code;

    #[Required, NullableField]
    public ?string $region;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
