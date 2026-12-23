<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\DTOs\CustomerPaginationMeta\Cursors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerPaginationMeta extends DTO
{
    #[Required]
    public Cursors $cursors;

    #[Required]
    public int $limit;
}
