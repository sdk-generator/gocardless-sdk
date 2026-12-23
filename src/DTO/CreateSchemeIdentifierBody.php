<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateSchemeIdentifierBody extends DTO
{
    public CreateSchemeIdentifierBodySchemeIdentifiers $scheme_identifiers;
}
