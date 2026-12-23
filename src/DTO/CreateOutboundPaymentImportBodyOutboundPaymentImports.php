<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\CreateOutboundPaymentImportBodyOutboundPaymentImportsEntryItems;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateOutboundPaymentImportBodyOutboundPaymentImports extends DTO
{
    #[Required]
    public CreateOutboundPaymentImportBodyOutboundPaymentImportsEntryItems $entry_items;

    public CreateOutboundPaymentImportBodyOutboundPaymentImportsLinks $links;
}
