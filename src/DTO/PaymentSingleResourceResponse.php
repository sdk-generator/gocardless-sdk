<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentSingleResourceResponse extends DTO
{
    public Payment $payments;
}
