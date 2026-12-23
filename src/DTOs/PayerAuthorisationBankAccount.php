<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Enums\CustomerBankAccountAccountType;
use \SDKRuntime\Models\DTO;

final class PayerAuthorisationBankAccount extends DTO
{
    public string $account_holder_name;

    public ?string $account_number;

    public ?string $account_number_ending;

    public ?string $account_number_suffix;

    public ?CustomerBankAccountAccountType $account_type;

    public ?string $bank_code;

    public ?string $bank_name;

    public ?string $branch_code;

    public ?string $country_code;

    public ?string $currency;

    public ?string $iban;

    public stdClass $metadata;
}
