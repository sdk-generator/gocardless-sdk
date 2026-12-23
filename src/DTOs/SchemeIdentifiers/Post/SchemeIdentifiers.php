<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\SchemeIdentifiers\Post;

use \GoCardlessSDK\DTOs\SchemeIdentifiers\Post\SchemeIdentifiers\Links;
use \GoCardlessSDK\Enums\SchemeIdentifierScheme;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SchemeIdentifiers extends DTO
{
    public Links $links;

    #[Required]
    public string $name;

    #[Required]
    public SchemeIdentifierScheme $scheme;
}
