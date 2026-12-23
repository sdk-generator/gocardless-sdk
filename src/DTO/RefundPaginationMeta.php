<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RefundPaginationMeta extends DTO
{
    #[Required]
    public RefundPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
