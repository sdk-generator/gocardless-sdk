<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RefundLinks extends DTO
{
    public string $mandate;

    public string $payment;
}
