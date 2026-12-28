<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Refunds\ByRefundId;

use \GoCardlessSDK\DTOs\Refunds\ByRefundId\Put\Refunds;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public Refunds $refunds;
}
