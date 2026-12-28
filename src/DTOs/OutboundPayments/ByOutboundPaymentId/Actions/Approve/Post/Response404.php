<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\ByOutboundPaymentId\Actions\Approve\Post;

use \GoCardlessSDK\DTOs\Error;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    #[Required]
    public Error $error;
}
