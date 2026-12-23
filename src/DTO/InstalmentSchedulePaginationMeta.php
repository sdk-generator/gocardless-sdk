<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InstalmentSchedulePaginationMeta extends DTO
{
    #[Required]
    public InstalmentSchedulePaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
