<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CustomerBankAccountArray;
use \SDKRuntime\Models\DTO;

final class CustomerBankAccountMultiResourceResponse extends DTO
{
    public CustomerBankAccountArray $customer_bank_accounts;

    public CustomerBankAccountPaginationMeta $meta;
}
