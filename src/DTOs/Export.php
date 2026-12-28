<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Enums\ExportExportType;
use \SDKRuntime\Models\DTO;

final class Export extends DTO
{
    public string $created_at;

    public string $currency;

    public ?string $download_url;

    public ?string $error_message;

    public ExportExportType $export_type;

    public string $id;
}
