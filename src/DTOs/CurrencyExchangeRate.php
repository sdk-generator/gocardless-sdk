<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CurrencyExchangeRate extends DTO
{
    #[Required]
    public string $rate;

    #[Required]
    public string $source;

    #[Required]
    public string $target;

    #[Required]
    public string $time;
}
