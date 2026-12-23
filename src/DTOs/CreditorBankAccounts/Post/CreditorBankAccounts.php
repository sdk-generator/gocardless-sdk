<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CreditorBankAccounts\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\CreditorBankAccounts\Post\CreditorBankAccounts\Links;
use \GoCardlessSDK\Enums\CreditorBankAccountAccountType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreditorBankAccounts extends DTO
{
    #[Required]
    public string $account_holder_name;

    public ?string $account_number;

    public ?CreditorBankAccountAccountType $account_type;

    public ?string $bank_code;

    public ?string $branch_code;

    public ?string $country_code;

    public ?string $currency;

    public ?string $iban;

    #[Required]
    public Links $links;

    public stdClass $metadata;

    public bool $set_as_default_payout_account;
}
