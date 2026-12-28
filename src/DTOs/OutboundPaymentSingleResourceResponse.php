<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutboundPaymentSingleResourceResponse extends DTO
{
    public OutboundPayment $outbound_payments;
}
