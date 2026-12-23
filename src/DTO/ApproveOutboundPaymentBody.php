<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"outbound_payments":{"additionalProperties":false}}}')]
final class ApproveOutboundPaymentBody extends DTO
{
    public stdClass $outbound_payments;
}
