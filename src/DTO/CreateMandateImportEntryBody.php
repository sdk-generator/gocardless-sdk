<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateMandateImportEntryBody extends DTO
{
    public CreateMandateImportEntryBodyMandateImportEntries $mandate_import_entries;
}
