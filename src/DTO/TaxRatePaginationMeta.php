<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TaxRatePaginationMeta extends DTO
{
    #[Required]
    public TaxRatePaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
