<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMandateImportEntryBodyMandateImportEntriesLinks extends DTO
{
    #[Required]
    public string $mandate_import;
}
