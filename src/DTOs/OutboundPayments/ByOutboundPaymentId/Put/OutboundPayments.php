<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Put;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutboundPayments extends DTO
{
    public ?stdClass $metadata;
}
