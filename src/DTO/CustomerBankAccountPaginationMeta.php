<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerBankAccountPaginationMeta extends DTO
{
    #[Required]
    public CustomerBankAccountPaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
