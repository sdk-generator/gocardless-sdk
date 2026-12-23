<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\ExportExportType;
use \SDKRuntime\Models\DTO;

final class ExportMultiResourceResponseExportsItem extends DTO
{
    public string $created_at;

    public string $currency;

    public ExportExportType $export_type;

    public string $id;
}
