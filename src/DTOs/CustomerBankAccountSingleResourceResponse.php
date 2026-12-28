<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CustomerBankAccountSingleResourceResponse extends DTO
{
    public CustomerBankAccount $customer_bank_accounts;
}
