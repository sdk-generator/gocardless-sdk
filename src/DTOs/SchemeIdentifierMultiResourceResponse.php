<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\SchemeIdentifierArray;
use \SDKRuntime\Models\DTO;

final class SchemeIdentifierMultiResourceResponse extends DTO
{
    public SchemeIdentifierPaginationMeta $meta;

    public SchemeIdentifierArray $scheme_identifiers;
}
