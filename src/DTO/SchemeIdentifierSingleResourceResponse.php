<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SchemeIdentifierSingleResourceResponse extends DTO
{
    public SchemeIdentifier $scheme_identifiers;
}
