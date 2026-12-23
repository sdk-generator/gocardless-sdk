<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MandateImportSingleResourceResponse extends DTO
{
    public MandateImport $mandate_imports;
}
