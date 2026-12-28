<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\Withdrawal;

use \GoCardlessSDK\DTOs\OutboundPayments\Withdrawal\Post\OutboundPayments;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public OutboundPayments $outbound_payments;
}
