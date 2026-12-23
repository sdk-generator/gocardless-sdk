<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\OutboundPaymentMultiResourceResponseOutboundPayments;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentMultiResourceResponse extends DTO
{
    public OutboundPaymentPaginationMeta $meta;

    public OutboundPaymentMultiResourceResponseOutboundPayments $outbound_payments;
}
