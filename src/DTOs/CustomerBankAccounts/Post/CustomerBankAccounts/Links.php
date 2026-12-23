<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CustomerBankAccounts\Post\CustomerBankAccounts;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    #[Required]
    public string $customer;

    public string $customer_bank_account_token;
}
