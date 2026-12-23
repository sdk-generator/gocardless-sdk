<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\Withdrawal\Post\OutboundPayments;

use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $creditor;
}
