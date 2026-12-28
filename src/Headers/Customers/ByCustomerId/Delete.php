<?php
declare(strict_types=1);

namespace GoCardlessSDK\Headers\Customers\ByCustomerId;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Delete extends Headers
{
    #[Wire('GoCardless-Version'), Required]
    public string $GoCardlessVersion;
}
