<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\OutboundPaymentImportEntryMultiResourceResponseOutboundPaymentImportEntries;
use \GoCardlessSDK\DTOs\OutboundPaymentImportEntryMultiResourceResponse\Meta;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntryMultiResourceResponse extends DTO
{
    public Meta $meta;

    public OutboundPaymentImportEntryMultiResourceResponseOutboundPaymentImportEntries $outbound_payment_import_entries;
}
