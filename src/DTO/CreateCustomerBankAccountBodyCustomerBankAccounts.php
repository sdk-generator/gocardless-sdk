<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\CreditorBankAccountAccountType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateCustomerBankAccountBodyCustomerBankAccounts extends DTO
{
    public string $account_holder_name;

    public ?string $account_number;

    public ?CreditorBankAccountAccountType $account_type;

    public ?string $bank_code;

    public ?string $branch_code;

    public ?string $country_code;

    public ?string $currency;

    public ?string $iban;

    #[Required]
    public CreateCustomerBankAccountBodyCustomerBankAccountsLinks $links;

    public stdClass $metadata;
}
