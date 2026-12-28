<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payments\Post\Payments;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    #[Required]
    public string $mandate;
}
