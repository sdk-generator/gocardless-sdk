<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateCreditorsBodyCreditors extends DTO
{
    public ?string $address_line1;

    public ?string $address_line2;

    public ?string $address_line3;

    public string $bank_reference_prefix;

    public ?string $city;

    public ?string $country_code;

    public UpdateCreditorsBodyCreditorsLinks $links;

    public string $name;

    public ?string $postal_code;

    public ?string $region;
}
