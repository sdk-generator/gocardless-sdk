<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentAccountPaginationMeta extends DTO
{
    #[Required]
    public PaymentAccountPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
