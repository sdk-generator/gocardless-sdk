<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntryMultiResourceResponseMeta extends DTO
{
    #[Required]
    public OutboundPaymentImportEntryMultiResourceResponseMetaCursors $cursors;

    #[Required]
    public int $limit;
}
