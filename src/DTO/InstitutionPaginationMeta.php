<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InstitutionPaginationMeta extends DTO
{
    #[Required]
    public InstitutionPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
