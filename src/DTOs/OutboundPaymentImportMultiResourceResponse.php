<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\OutboundPaymentImportArray;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportMultiResourceResponse extends DTO
{
    public OutboundPaymentImportPaginationMeta $meta;

    public OutboundPaymentImportArray $outbound_payment_imports;
}
