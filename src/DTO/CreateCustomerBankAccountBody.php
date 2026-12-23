<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateCustomerBankAccountBody extends DTO
{
    public CreateCustomerBankAccountBodyCustomerBankAccounts $customer_bank_accounts;
}
