<?php
declare(strict_types=1);

namespace GoCardlessSDK\Headers\OutboundPayments\ByOutboundPaymentId\Actions\Approve;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('GoCardless-Version'), Required]
    public string $GoCardlessVersion;
}
