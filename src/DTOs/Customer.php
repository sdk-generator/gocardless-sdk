<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Length, NullableField};
use \SDKRuntime\Models\DTO;

final class Customer extends DTO
{
    #[Length(max: 255), NullableField]
    public ?string $address_line1;

    #[Length(max: 255), NullableField]
    public ?string $address_line2;

    #[Length(max: 255), NullableField]
    public ?string $address_line3;

    #[Length(max: 255), NullableField]
    public ?string $city;

    #[Length(max: 255), NullableField]
    public ?string $company_name;

    #[Length(max: 2), NullableField]
    public ?string $country_code;

    public string $created_at;

    #[Length(max: 10), NullableField]
    public ?string $danish_identity_number;

    #[Length(max: 255), NullableField]
    public ?string $email;

    #[Length(max: 255), NullableField]
    public ?string $family_name;

    #[Length(max: 255), NullableField]
    public ?string $given_name;

    public string $id;

    #[Length(max: 2), NullableField]
    public ?string $language;

    public stdClass $metadata;

    #[Length(max: 30), NullableField]
    public ?string $phone_number;

    #[Length(max: 20), NullableField]
    public ?string $postal_code;

    #[Length(max: 255), NullableField]
    public ?string $region;

    #[Length(max: 12), NullableField]
    public ?string $swedish_identity_number;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
