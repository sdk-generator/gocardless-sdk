<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingRequestTemplatePaginationMeta extends DTO
{
    #[Required]
    public BillingRequestTemplatePaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
