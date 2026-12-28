<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PayoutSingleResourceResponse extends DTO
{
    public Payout $payouts;
}
