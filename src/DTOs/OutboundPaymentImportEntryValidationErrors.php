<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\DTOs\OutboundPaymentImportEntryValidationErrors\OutboundPayment;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntryValidationErrors extends DTO
{
    public OutboundPayment $outbound_payment;
}
