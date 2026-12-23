<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CurrencyExchangeRatePaginationMeta extends DTO
{
    #[Required]
    public CurrencyExchangeRatePaginationMetaCursors $cursors;

    #[Required]
    public int $limit;
}
