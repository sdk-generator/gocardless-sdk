<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\DTOs\CreditorBankAccountPaginationMeta\Cursors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreditorBankAccountPaginationMeta extends DTO
{
    #[Required]
    public Cursors $cursors;

    #[Required]
    public int $limit;
}
