<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MandatePaginationMeta extends DTO
{
    #[Required]
    public MandatePaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
