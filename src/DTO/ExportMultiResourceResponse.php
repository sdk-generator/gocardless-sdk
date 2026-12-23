<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\ExportMultiResourceResponseExports;
use \SDKRuntime\Models\DTO;

final class ExportMultiResourceResponse extends DTO
{
    public ExportMultiResourceResponseExports $exports;

    public ExportPaginationMeta $meta;
}
