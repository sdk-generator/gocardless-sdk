<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentAccountLinks extends DTO
{
    public string $creditor;
}
