<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\BankDetailsLookupScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMandateImportBodyMandateImports extends DTO
{
    public CreateMandateImportBodyMandateImportsLinks $links;

    #[Required]
    public BankDetailsLookupScheme $scheme;
}
