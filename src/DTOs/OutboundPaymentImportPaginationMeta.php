<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\DTOs\OutboundPaymentImportPaginationMeta\Cursors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportPaginationMeta extends DTO
{
    #[Required]
    public Cursors $cursors;

    #[Required]
    public int $limit;
}
