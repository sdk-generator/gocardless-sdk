<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MandateImportEntrySingleResourceResponse extends DTO
{
    public MandateImportEntry $mandate_import_entries;
}
