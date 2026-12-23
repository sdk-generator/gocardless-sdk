<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateCustomerBankAccountsBody extends DTO
{
    public UpdateCustomerBankAccountsBodyCustomerBankAccounts $customer_bank_accounts;
}
