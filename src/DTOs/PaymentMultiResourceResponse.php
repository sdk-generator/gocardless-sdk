<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\PaymentArray;
use \SDKRuntime\Models\DTO;

final class PaymentMultiResourceResponse extends DTO
{
    public PaymentPaginationMeta $meta;

    public PaymentArray $payments;
}
