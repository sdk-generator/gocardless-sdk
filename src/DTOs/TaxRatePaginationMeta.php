<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\DTOs\TaxRatePaginationMeta\Cursors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TaxRatePaginationMeta extends DTO
{
    #[Required]
    public Cursors $cursors;

    #[Required]
    public int $limit;
}
