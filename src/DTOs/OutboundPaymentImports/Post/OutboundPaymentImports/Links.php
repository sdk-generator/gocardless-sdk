<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentImports\Post\OutboundPaymentImports;

use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $creditor;
}
