<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaginationMetaCursors extends DTO
{
    #[Required]
    public string $after;

    #[Required]
    public string $before;
}
