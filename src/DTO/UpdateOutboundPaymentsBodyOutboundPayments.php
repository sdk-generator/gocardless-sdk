<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class UpdateOutboundPaymentsBodyOutboundPayments extends DTO
{
    public ?stdClass $metadata;
}
