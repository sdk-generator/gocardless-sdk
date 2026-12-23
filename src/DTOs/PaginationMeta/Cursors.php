<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\PaginationMeta;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Cursors extends DTO
{
    #[Required]
    public string $after;

    #[Required]
    public string $before;
}
