<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\DTOs\SchemeIdentifierPaginationMeta\Cursors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SchemeIdentifierPaginationMeta extends DTO
{
    #[Required]
    public Cursors $cursors;

    #[Required]
    public int $limit;
}
