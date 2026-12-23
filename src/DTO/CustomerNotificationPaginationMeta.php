<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerNotificationPaginationMeta extends DTO
{
    #[Required]
    public CustomerNotificationPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
