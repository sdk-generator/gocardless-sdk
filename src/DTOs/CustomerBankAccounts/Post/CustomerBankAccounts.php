<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CustomerBankAccounts\Post;

use \stdClass;
use \GoCardlessSDK\DTOs\CustomerBankAccounts\Post\CustomerBankAccounts\Links;
use \GoCardlessSDK\Enums\CustomerBankAccountAccountType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerBankAccounts extends DTO
{
    public string $account_holder_name;

    public ?string $account_number;

    public ?CustomerBankAccountAccountType $account_type;

    public ?string $bank_code;

    public ?string $branch_code;

    public ?string $country_code;

    public ?string $currency;

    public ?string $iban;

    #[Required]
    public Links $links;

    public stdClass $metadata;
}
