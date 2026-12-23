<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BankAccountHolderVerifications\ByBankAccountHolderVerificationId\Get;

use \GoCardlessSDK\DTOs\Error;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response401 extends DTO
{
    #[Required]
    public Error $error;
}
