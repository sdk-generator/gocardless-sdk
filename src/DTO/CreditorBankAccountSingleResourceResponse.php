<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreditorBankAccountSingleResourceResponse extends DTO
{
    public CreditorBankAccount $creditor_bank_accounts;
}
