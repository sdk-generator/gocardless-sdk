<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMandateImportEntryBodyMandateImportEntriesAmendment extends DTO
{
    #[Required]
    public string $original_creditor_id;

    #[Required]
    public string $original_creditor_name;

    #[Required]
    public string $original_mandate_reference;
}
