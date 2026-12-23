<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentAccountTransactionPaginationMeta extends DTO
{
    #[Required]
    public PaymentAccountTransactionPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
