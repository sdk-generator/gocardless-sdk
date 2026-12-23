<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreatePaymentResponse422 extends DTO
{
    #[Required]
    public Error $error;
}
