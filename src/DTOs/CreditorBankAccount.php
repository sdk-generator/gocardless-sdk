<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{CreditorBankAccountAccountType, CreditorBankAccountVerificationStatus};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class CreditorBankAccount extends DTO
{
    public string $account_holder_name;

    public ?string $account_number_ending;

    public ?CreditorBankAccountAccountType $account_type;

    public ?string $bank_name;

    public ?string $country_code;

    public string $created_at;

    public ?string $currency;

    public bool $enabled;

    public string $id;

    public CreditorBankAccountLinks $links;

    public stdClass $metadata;

    public CreditorBankAccountVerificationStatus $verification_status;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
