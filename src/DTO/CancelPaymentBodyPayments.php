<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class CancelPaymentBodyPayments extends DTO
{
    public stdClass $metadata;
}
