<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreditorBankAccountPaginationMeta extends DTO
{
    #[Required]
    public CreditorBankAccountPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
