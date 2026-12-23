<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\SchemeIdentifierMultiResourceResponseSchemeIdentifiers;
use \SDKRuntime\Models\DTO;

final class SchemeIdentifierMultiResourceResponse extends DTO
{
    public SchemeIdentifierPaginationMeta $meta;

    public SchemeIdentifierMultiResourceResponseSchemeIdentifiers $scheme_identifiers;
}
