<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetFundsAvailabilityResponse400 extends DTO
{
    #[Required]
    public Error $error;
}
