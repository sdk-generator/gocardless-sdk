<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ExportMultiResourceResponse\Exports;
use \SDKRuntime\Models\DTO;

final class ExportMultiResourceResponse extends DTO
{
    public Exports $exports;

    public ExportPaginationMeta $meta;
}
