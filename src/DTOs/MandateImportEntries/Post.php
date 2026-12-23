<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandateImportEntries;

use \GoCardlessSDK\DTOs\MandateImportEntries\Post\MandateImportEntries;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public MandateImportEntries $mandate_import_entries;
}
