<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\CreditorBankAccounts\Post\CreditorBankAccounts;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    #[Required]
    public string $creditor;
}
