<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Creditors\ByCreditorId\Put;

use \GoCardlessSDK\DTOs\Creditors\ByCreditorId\Put\Creditors\Links;
use \SDKRuntime\Models\DTO;

final class Creditors extends DTO
{
    public ?string $address_line1;

    public ?string $address_line2;

    public ?string $address_line3;

    public string $bank_reference_prefix;

    public ?string $city;

    public ?string $country_code;

    public Links $links;

    public string $name;

    public ?string $postal_code;

    public ?string $region;
}
