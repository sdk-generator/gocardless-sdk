<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateRedirectFlowBodyRedirectFlowsPrefilledCustomer extends DTO
{
    public ?string $address_line1;

    public ?string $address_line2;

    public ?string $address_line3;

    public ?string $city;

    public ?string $company_name;

    public ?string $country_code;

    public ?string $danish_identity_number;

    public ?string $email;

    public ?string $family_name;

    public ?string $given_name;

    public ?string $language;

    public ?string $phone_number;

    public ?string $postal_code;

    public ?string $region;

    public ?string $swedish_identity_number;
}
