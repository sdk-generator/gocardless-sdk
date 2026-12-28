<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payouts\ByPayoutId\Put;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Payouts extends DTO
{
    public stdClass $metadata;
}
