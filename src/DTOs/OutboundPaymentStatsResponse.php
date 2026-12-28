<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\DTOs\OutboundPaymentStatsResponse\OutboundPayments;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentStatsResponse extends DTO
{
    public OutboundPayments $outbound_payments;
}
