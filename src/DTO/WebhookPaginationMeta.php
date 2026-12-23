<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WebhookPaginationMeta extends DTO
{
    #[Required]
    public WebhookPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
