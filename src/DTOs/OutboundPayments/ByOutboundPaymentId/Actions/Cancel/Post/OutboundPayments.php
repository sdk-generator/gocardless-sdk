<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Actions\Cancel\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class OutboundPayments extends DTO
{
    public ?stdClass $metadata;
}
