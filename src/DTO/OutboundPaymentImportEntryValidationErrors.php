<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntryValidationErrors extends DTO
{
    public OutboundPaymentImportEntryValidationErrorsOutboundPayment $outbound_payment;
}
