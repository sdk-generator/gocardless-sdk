<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VerificationDetailPaginationMeta extends DTO
{
    #[Required]
    public VerificationDetailPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
