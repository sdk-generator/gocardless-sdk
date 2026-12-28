<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CreditorBankAccounts;

use \GoCardlessSDK\DTOs\CreditorBankAccounts\Post\CreditorBankAccounts;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public CreditorBankAccounts $creditor_bank_accounts;
}
