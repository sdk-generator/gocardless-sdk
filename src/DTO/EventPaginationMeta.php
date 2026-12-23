<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventPaginationMeta extends DTO
{
    #[Required]
    public EventPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
