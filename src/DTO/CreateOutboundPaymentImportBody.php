<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateOutboundPaymentImportBody extends DTO
{
    public CreateOutboundPaymentImportBodyOutboundPaymentImports $outbound_payment_imports;
}
