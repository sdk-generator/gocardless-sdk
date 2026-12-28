<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentImports;

use \GoCardlessSDK\DTOs\OutboundPaymentImports\Post\OutboundPaymentImports;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public OutboundPaymentImports $outbound_payment_imports;
}
