<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Actions\Cancel;

use \GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Actions\Cancel\Post\OutboundPayments;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public OutboundPayments $outbound_payments;
}
