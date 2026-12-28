<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CustomerBankAccounts;

use \GoCardlessSDK\DTOs\CustomerBankAccounts\Post\CustomerBankAccounts;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public CustomerBankAccounts $customer_bank_accounts;
}
