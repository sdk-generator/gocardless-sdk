<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\OutboundPaymentImportMultiResourceResponseOutboundPaymentImports;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportMultiResourceResponse extends DTO
{
    public OutboundPaymentImportPaginationMeta $meta;

    public OutboundPaymentImportMultiResourceResponseOutboundPaymentImports $outbound_payment_imports;
}
