<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CancelOutboundPaymentBody extends DTO
{
    public CancelOutboundPaymentBodyOutboundPayments $outbound_payments;
}
