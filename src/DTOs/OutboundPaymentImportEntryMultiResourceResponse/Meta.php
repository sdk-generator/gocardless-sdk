<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentImportEntryMultiResourceResponse;

use \GoCardlessSDK\DTOs\OutboundPaymentImportEntryMultiResourceResponse\Meta\Cursors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Meta extends DTO
{
    #[Required]
    public Cursors $cursors;

    #[Required]
    public int $limit;
}
