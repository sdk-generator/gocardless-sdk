<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId;

use \GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Put\OutboundPayments;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public OutboundPayments $outbound_payments;
}
