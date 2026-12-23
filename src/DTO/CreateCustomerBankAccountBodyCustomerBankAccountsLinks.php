<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateCustomerBankAccountBodyCustomerBankAccountsLinks extends DTO
{
    #[Required]
    public string $customer;

    public string $customer_bank_account_token;
}
