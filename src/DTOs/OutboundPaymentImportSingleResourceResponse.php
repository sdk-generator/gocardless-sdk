<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportSingleResourceResponse extends DTO
{
    public OutboundPaymentImport $outbound_payment_imports;
}
