<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class UpdatePaymentsBodyPayments extends DTO
{
    public stdClass $metadata;

    public bool $retry_if_possible;
}
