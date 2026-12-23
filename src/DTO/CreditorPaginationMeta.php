<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreditorPaginationMeta extends DTO
{
    #[Required]
    public CreditorPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
