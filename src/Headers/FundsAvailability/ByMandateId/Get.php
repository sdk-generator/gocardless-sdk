<?php
declare(strict_types=1);

namespace GoCardlessSDK\Headers\FundsAvailability\ByMandateId;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    #[Wire('GoCardless-Version'), Required]
    public string $GoCardlessVersion;
}
