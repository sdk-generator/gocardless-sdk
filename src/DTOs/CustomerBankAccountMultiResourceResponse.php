<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CustomerBankAccountMultiResourceResponseCustomerBankAccounts;
use \SDKRuntime\Models\DTO;

final class CustomerBankAccountMultiResourceResponse extends DTO
{
    public CustomerBankAccountMultiResourceResponseCustomerBankAccounts $customer_bank_accounts;

    public CustomerBankAccountPaginationMeta $meta;
}
