<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CreditorBankAccountMultiResourceResponseCreditorBankAccounts;
use \SDKRuntime\Models\DTO;

final class CreditorBankAccountMultiResourceResponse extends DTO
{
    public CreditorBankAccountMultiResourceResponseCreditorBankAccounts $creditor_bank_accounts;

    public CreditorBankAccountPaginationMeta $meta;
}
