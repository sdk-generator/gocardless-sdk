<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CreditorSchemeIdentifiers;

use \GoCardlessSDK\Enums\{SchemeIdentifierCurrency, SchemeIdentifierScheme, SchemeIdentifierStatus};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ?string $address_line1;

    public ?string $address_line2;

    public ?string $address_line3;

    public bool $can_specify_mandate_reference;

    public ?string $city;

    public ?string $country_code;

    public string $created_at;

    public SchemeIdentifierCurrency $currency;

    public ?string $email;

    public string $id;

    public int $minimum_advance_notice;

    public string $name;

    public ?string $phone_number;

    public ?string $postal_code;

    public ?string $reference;

    public ?string $region;

    public SchemeIdentifierScheme $scheme;

    public SchemeIdentifierStatus $status;
}
