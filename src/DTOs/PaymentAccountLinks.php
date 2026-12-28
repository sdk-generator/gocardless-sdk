<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentAccountLinks extends DTO
{
    public string $creditor;
}
