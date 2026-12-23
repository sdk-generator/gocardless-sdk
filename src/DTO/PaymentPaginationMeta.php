<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentPaginationMeta extends DTO
{
    #[Required]
    public PaymentPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
