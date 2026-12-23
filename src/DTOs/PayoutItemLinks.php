<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PayoutItemLinks extends DTO
{
    public string $mandate;

    public string $payment;

    public string $refund;
}
