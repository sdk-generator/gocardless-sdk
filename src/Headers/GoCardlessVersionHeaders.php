<?php
declare(strict_types=1);

namespace GoCardlessSDK\Headers;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class GoCardlessVersionHeaders extends Headers
{
    #[Wire('GoCardless-Version'), Required]
    public string $GoCardlessVersion;
}
