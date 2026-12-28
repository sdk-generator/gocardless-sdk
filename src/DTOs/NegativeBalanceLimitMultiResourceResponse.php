<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\NegativeBalanceLimitArray;
use \SDKRuntime\Models\DTO;

final class NegativeBalanceLimitMultiResourceResponse extends DTO
{
    public NegativeBalanceLimitPaginationMeta $meta;

    public NegativeBalanceLimitArray $negative_balance_limits;
}
