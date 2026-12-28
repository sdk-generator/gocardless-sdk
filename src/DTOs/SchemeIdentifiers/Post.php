<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\SchemeIdentifiers;

use \GoCardlessSDK\DTOs\SchemeIdentifiers\Post\SchemeIdentifiers;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public SchemeIdentifiers $scheme_identifiers;
}
