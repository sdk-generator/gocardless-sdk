<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportPaginationMeta extends DTO
{
    #[Required]
    public OutboundPaymentImportPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
