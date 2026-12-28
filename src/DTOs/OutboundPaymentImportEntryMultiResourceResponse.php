<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\OutboundPaymentImportEntryArray;
use \GoCardlessSDK\DTOs\OutboundPaymentImportEntryMultiResourceResponse\Meta;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntryMultiResourceResponse extends DTO
{
    public Meta $meta;

    public OutboundPaymentImportEntryArray $outbound_payment_import_entries;
}
