<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\ExportMultiResourceResponse\Exports;

use \GoCardlessSDK\Enums\ExportExportType;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $created_at;

    public string $currency;

    public ExportExportType $export_type;

    public string $id;
}
