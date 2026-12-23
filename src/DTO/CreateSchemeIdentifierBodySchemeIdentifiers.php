<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\SchemeIdentifierScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateSchemeIdentifierBodySchemeIdentifiers extends DTO
{
    public CreateSchemeIdentifierBodySchemeIdentifiersLinks $links;

    #[Required]
    public string $name;

    #[Required]
    public SchemeIdentifierScheme $scheme;
}
