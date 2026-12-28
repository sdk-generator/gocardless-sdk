<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandatePdfs\Post;

use \GoCardlessSDK\DTOs\MandatePdfs\Post\MandatePdfs\Links;
use \GoCardlessSDK\Enums\{MandatePdfAccountType, MandatePdfSubscriptionFrequency};
use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class MandatePdfs extends DTO
{
    public ?string $account_holder_name;

    public ?string $account_number;

    public ?MandatePdfAccountType $account_type;

    #[Length(max: 255), NullableField]
    public ?string $address_line1;

    #[Length(max: 255), NullableField]
    public ?string $address_line2;

    #[Length(max: 255), NullableField]
    public ?string $address_line3;

    public ?string $bank_code;

    public ?string $bic;

    public ?string $branch_code;

    #[Length(max: 255), NullableField]
    public ?string $city;

    public ?string $company_name;

    public ?string $country_code;

    public ?string $danish_identity_number;

    public ?string $family_name;

    public ?string $given_name;

    public ?string $iban;

    public Links $links;

    public ?string $mandate_reference;

    public ?string $payer_ip_address;

    public ?string $phone_number;

    #[Length(max: 20), NullableField]
    public ?string $postal_code;

    #[Length(max: 255), NullableField]
    public ?string $region;

    public ?string $scheme;

    public ?string $signature_date;

    public string|int|null $subscription_amount;

    public ?MandatePdfSubscriptionFrequency $subscription_frequency;

    public ?string $swedish_identity_number;
}
