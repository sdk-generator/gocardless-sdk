<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentPaginationMeta extends DTO
{
    #[Required]
    public OutboundPaymentPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
