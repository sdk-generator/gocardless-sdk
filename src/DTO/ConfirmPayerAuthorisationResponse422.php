<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConfirmPayerAuthorisationResponse422 extends DTO
{
    #[Required]
    public Error $error;
}
