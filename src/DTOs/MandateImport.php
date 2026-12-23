<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{MandateImportScheme, MandateImportStatus};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class MandateImport extends DTO
{
    #[Required]
    public string $created_at;

    #[Required]
    public string $id;

    #[Required]
    public MandateImportLinks $links;

    #[Required]
    public MandateImportScheme $scheme;

    #[Required]
    public MandateImportStatus $status;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
