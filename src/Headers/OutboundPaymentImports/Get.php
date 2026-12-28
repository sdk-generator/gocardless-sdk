<?php
declare(strict_types=1);

namespace GoCardlessSDK\Headers\OutboundPaymentImports;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    #[Wire('GoCardless-Version'), Required]
    public string $GoCardlessVersion;
}
