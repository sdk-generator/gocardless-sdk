<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MandateImportEntryPaginationMeta extends DTO
{
    #[Required]
    public MandateImportEntryPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
