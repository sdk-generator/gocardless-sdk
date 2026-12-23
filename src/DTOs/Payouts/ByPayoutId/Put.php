<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payouts\ByPayoutId;

use \GoCardlessSDK\DTOs\Payouts\ByPayoutId\Put\Payouts;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public Payouts $payouts;
}
