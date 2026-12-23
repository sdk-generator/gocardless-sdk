<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\PayoutMultiResourceResponsePayouts;
use \SDKRuntime\Models\DTO;

final class PayoutMultiResourceResponse extends DTO
{
    public PayoutPaginationMeta $meta;

    public PayoutMultiResourceResponsePayouts $payouts;
}
