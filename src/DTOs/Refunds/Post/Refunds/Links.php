<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Refunds\Post\Refunds;

use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $mandate;

    public string $payment;
}
