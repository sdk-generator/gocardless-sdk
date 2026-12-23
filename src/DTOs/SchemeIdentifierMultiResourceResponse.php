<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\SchemeIdentifierMultiResourceResponseSchemeIdentifiers;
use \SDKRuntime\Models\DTO;

final class SchemeIdentifierMultiResourceResponse extends DTO
{
    public SchemeIdentifierPaginationMeta $meta;

    public SchemeIdentifierMultiResourceResponseSchemeIdentifiers $scheme_identifiers;
}
