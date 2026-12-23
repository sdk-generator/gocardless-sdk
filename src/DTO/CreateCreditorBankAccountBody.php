<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateCreditorBankAccountBody extends DTO
{
    public CreateCreditorBankAccountBodyCreditorBankAccounts $creditor_bank_accounts;
}
