<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MandateImportEntrySingleResourceResponse extends DTO
{
    public MandateImportEntry $mandate_import_entries;
}
