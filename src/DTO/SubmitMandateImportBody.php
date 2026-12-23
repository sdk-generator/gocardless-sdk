<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"mandate_imports":{"additionalProperties":false}}}')]
final class SubmitMandateImportBody extends DTO
{
    public stdClass $mandate_imports;
}
