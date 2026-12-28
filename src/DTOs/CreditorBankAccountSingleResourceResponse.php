<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CreditorBankAccountSingleResourceResponse extends DTO
{
    public CreditorBankAccount $creditor_bank_accounts;
}
