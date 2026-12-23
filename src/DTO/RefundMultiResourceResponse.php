<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\RefundMultiResourceResponseRefunds;
use \SDKRuntime\Models\DTO;

final class RefundMultiResourceResponse extends DTO
{
    public RefundPaginationMeta $meta;

    public RefundMultiResourceResponseRefunds $refunds;
}
