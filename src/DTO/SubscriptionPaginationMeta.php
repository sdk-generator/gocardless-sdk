<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionPaginationMeta extends DTO
{
    #[Required]
    public SubscriptionPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
