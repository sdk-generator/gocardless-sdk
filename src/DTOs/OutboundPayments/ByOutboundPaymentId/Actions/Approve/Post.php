<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Actions\Approve;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"outbound_payments":{"additionalProperties":false}}}')]
final class Post extends DTO
{
    public stdClass $outbound_payments;
}
