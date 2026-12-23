<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockPaginationMeta extends DTO
{
    #[Required]
    public BlockPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
