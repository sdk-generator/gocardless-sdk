<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BankAccountHolderVerifications;

use \GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post\BankAccountHolderVerifications;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BankAccountHolderVerifications $bank_account_holder_verifications;
}
