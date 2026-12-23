<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandateImportEntries\Post\MandateImportEntries;

use \stdClass;
use \GoCardlessSDK\Enums\MandateAuthorisationSource;
use \SDKRuntime\Models\DTO;

final class Mandate extends DTO
{
    public MandateAuthorisationSource $authorisation_source;

    public stdClass $metadata;

    public ?string $reference;
}
