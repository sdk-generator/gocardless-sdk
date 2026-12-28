<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestResources;

use \GoCardlessSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class CustomerBillingDetail extends DTO
{
    #[Length(max: 255), NullableField]
    public ?string $address_line1;

    #[Length(max: 255), NullableField]
    public ?string $address_line2;

    #[Length(max: 255), NullableField]
    public ?string $address_line3;

    #[Length(max: 255), NullableField]
    public ?string $city;

    #[Length(max: 2), NullableField]
    public ?string $country_code;

    public string $created_at;

    #[Length(max: 10), NullableField]
    public ?string $danish_identity_number;

    public string $id;

    public ?string $ip_address;

    #[Length(max: 20), NullableField]
    public ?string $postal_code;

    #[Length(max: 255), NullableField]
    public ?string $region;

    public Strings $schemes;

    #[Length(max: 12), NullableField]
    public ?string $swedish_identity_number;
}
