<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OutboundPaymentStatsResponse extends DTO
{
    public OutboundPaymentStatsResponseOutboundPayments $outbound_payments;
}
