<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\NegativeBalanceLimitMultiResourceResponseNegativeBalanceLimits;
use \SDKRuntime\Models\DTO;

final class NegativeBalanceLimitMultiResourceResponse extends DTO
{
    public NegativeBalanceLimitPaginationMeta $meta;

    public NegativeBalanceLimitMultiResourceResponseNegativeBalanceLimits $negative_balance_limits;
}
