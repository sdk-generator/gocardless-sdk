<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateOutboundPaymentsBody extends DTO
{
    public UpdateOutboundPaymentsBodyOutboundPayments $outbound_payments;
}
