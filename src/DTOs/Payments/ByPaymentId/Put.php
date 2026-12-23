<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payments\ByPaymentId;

use \GoCardlessSDK\DTOs\Payments\ByPaymentId\Put\Payments;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public Payments $payments;
}
