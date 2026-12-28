<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RefundSingleResourceResponse extends DTO
{
    public Refund $refunds;
}
