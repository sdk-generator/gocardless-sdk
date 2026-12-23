<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\MandateImportEntryMultiResourceResponseMandateImportEntries;
use \SDKRuntime\Models\DTO;

final class MandateImportEntryMultiResourceResponse extends DTO
{
    public MandateImportEntryMultiResourceResponseMandateImportEntries $mandate_import_entries;

    public MandateImportEntryPaginationMeta $meta;
}
