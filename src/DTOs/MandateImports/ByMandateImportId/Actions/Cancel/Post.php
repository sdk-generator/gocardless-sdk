<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandateImports\ByMandateImportId\Actions\Cancel;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"mandate_imports":{"additionalProperties":false}}}')]
final class Post extends DTO
{
    public stdClass $mandate_imports;
}
