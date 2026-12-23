<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class WithdrawalOutboundPaymentsBody extends DTO
{
    public WithdrawalOutboundPaymentsBodyOutboundPayments $outbound_payments;
}
