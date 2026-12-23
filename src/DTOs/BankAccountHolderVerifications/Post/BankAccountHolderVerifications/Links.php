<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BankAccountHolderVerifications\Post\BankAccountHolderVerifications;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    #[Required]
    public string $bank_account;
}
