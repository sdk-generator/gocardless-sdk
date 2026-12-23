<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\PaymentAccounts\ByPaymentAccountTransactionId\Transactions\Get;

use \GoCardlessSDK\DTOs\Error;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response400 extends DTO
{
    #[Required]
    public Error $error;
}
