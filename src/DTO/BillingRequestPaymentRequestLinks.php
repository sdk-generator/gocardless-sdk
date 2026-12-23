<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingRequestPaymentRequestLinks extends DTO
{
    public string $payment;
}
