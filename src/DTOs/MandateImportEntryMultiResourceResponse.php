<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\MandateImportEntryArray;
use \SDKRuntime\Models\DTO;

final class MandateImportEntryMultiResourceResponse extends DTO
{
    public MandateImportEntryArray $mandate_import_entries;

    public MandateImportEntryPaginationMeta $meta;
}
