<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class MandateImportEntry extends DTO
{
    #[Required]
    public string $created_at;

    #[Required]
    public MandateImportEntryLinks $links;

    #[Required, NullableField]
    public ?stdClass $processing_errors;

    #[Required, Length(max: 255), NullableField]
    public ?string $record_identifier;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
