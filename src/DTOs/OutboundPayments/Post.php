<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments;

use \GoCardlessSDK\DTOs\OutboundPayments\Post\OutboundPayments;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public OutboundPayments $outbound_payments;
}
