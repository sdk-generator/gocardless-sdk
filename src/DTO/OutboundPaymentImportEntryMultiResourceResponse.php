<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\OutboundPaymentImportEntryMultiResourceResponseOutboundPaymentImportEntries;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntryMultiResourceResponse extends DTO
{
    public OutboundPaymentImportEntryMultiResourceResponseMeta $meta;

    public OutboundPaymentImportEntryMultiResourceResponseOutboundPaymentImportEntries $outbound_payment_import_entries;
}
