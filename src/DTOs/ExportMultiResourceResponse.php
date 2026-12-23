<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ExportMultiResourceResponseExports;
use \SDKRuntime\Models\DTO;

final class ExportMultiResourceResponse extends DTO
{
    public ExportMultiResourceResponseExports $exports;

    public ExportPaginationMeta $meta;
}
