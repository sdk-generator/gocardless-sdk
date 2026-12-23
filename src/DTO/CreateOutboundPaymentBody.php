<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateOutboundPaymentBody extends DTO
{
    public CreateOutboundPaymentBodyOutboundPayments $outbound_payments;
}
