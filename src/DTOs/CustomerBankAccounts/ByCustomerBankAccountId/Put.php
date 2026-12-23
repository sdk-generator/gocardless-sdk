<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CustomerBankAccounts\ByCustomerBankAccountId;

use \GoCardlessSDK\DTOs\CustomerBankAccounts\ByCustomerBankAccountId\Put\CustomerBankAccounts;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public CustomerBankAccounts $customer_bank_accounts;
}
