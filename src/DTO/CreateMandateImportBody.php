<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateMandateImportBody extends DTO
{
    public CreateMandateImportBodyMandateImports $mandate_imports;
}
