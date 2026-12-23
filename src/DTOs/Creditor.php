<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\{CreditorSchemeIdentifiers, ValueMap};
use \GoCardlessSDK\Enums\{CreditorCreditorType, CreditorFxPayoutCurrency, CreditorVerificationStatus};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class Creditor extends DTO
{
    public ?string $address_line1;

    public ?string $address_line2;

    public ?string $address_line3;

    public string $bank_reference_prefix;

    public bool $can_create_refunds;

    public ?string $city;

    public ?string $country_code;

    public string $created_at;

    public ?CreditorCreditorType $creditor_type;

    public bool $custom_payment_pages_enabled;

    public ?CreditorFxPayoutCurrency $fx_payout_currency;

    public string $id;

    public CreditorLinks $links;

    public ?string $logo_url;

    public bool $mandate_imports_enabled;

    public bool $merchant_responsible_for_notifications;

    public string $name;

    public ?string $postal_code;

    public ?string $region;

    public CreditorSchemeIdentifiers $scheme_identifiers;

    public CreditorVerificationStatus $verification_status;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
