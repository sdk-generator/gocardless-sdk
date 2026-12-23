<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SchemeIdentifierPaginationMeta extends DTO
{
    #[Required]
    public SchemeIdentifierPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
