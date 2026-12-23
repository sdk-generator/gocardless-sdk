<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NegativeBalanceLimitPaginationMeta extends DTO
{
    #[Required]
    public NegativeBalanceLimitPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
