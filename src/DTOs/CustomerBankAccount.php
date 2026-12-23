<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{CustomerBankAccountAccountType, CustomerBankAccountPayerNameVerificationResult};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class CustomerBankAccount extends DTO
{
    public string $account_holder_name;

    public ?string $account_number_ending;

    public ?CustomerBankAccountAccountType $account_type;

    public ?string $bank_account_token;

    public ?string $bank_name;

    public ?string $country_code;

    public string $created_at;

    public ?string $currency;

    public bool $enabled;

    public string $id;

    public CustomerBankAccountLinks $links;

    public stdClass $metadata;

    public CustomerBankAccountPayerNameVerificationResult $payer_name_verification_result;

    public bool $trusted_recipient;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
