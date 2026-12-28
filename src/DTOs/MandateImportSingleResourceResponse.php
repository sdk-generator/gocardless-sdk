<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MandateImportSingleResourceResponse extends DTO
{
    public MandateImport $mandate_imports;
}
