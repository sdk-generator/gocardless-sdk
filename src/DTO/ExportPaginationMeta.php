<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExportPaginationMeta extends DTO
{
    #[Required]
    public ExportPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
