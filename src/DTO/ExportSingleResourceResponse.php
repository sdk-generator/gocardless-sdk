<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ExportSingleResourceResponse extends DTO
{
    public Export $exports;
}
