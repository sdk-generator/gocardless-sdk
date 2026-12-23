<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PayoutSingleResourceResponse extends DTO
{
    public Payout $payouts;
}
