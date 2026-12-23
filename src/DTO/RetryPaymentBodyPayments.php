<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class RetryPaymentBodyPayments extends DTO
{
    public ?string $charge_date;

    public stdClass $metadata;
}
