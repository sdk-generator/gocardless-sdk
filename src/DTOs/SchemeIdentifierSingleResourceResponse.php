<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SchemeIdentifierSingleResourceResponse extends DTO
{
    public SchemeIdentifier $scheme_identifiers;
}
