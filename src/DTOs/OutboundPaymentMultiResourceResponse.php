<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\OutboundPaymentArray;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentMultiResourceResponse extends DTO
{
    public OutboundPaymentPaginationMeta $meta;

    public OutboundPaymentArray $outbound_payments;
}
