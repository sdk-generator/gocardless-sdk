<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingRequestPaginationMeta extends DTO
{
    #[Required]
    public BillingRequestPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
