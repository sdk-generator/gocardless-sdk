<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payments\ByPaymentId\Put;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Payments extends DTO
{
    public stdClass $metadata;

    public bool $retry_if_possible;
}
