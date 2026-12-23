<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PayoutItemPaginationMeta extends DTO
{
    #[Required]
    public PayoutItemPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
