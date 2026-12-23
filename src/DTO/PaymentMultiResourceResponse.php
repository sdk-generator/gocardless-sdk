<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\PaymentMultiResourceResponsePayments;
use \SDKRuntime\Models\DTO;

final class PaymentMultiResourceResponse extends DTO
{
    public PaymentPaginationMeta $meta;

    public PaymentMultiResourceResponsePayments $payments;
}
