<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestResources;

use \stdClass;
use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class Customer extends DTO
{
    #[Length(max: 255), NullableField]
    public ?string $company_name;

    public string $created_at;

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
}
