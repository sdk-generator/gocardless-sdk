<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\RefundArray;
use \SDKRuntime\Models\DTO;

final class RefundMultiResourceResponse extends DTO
{
    public RefundPaginationMeta $meta;

    public RefundArray $refunds;
}
