<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Creditors\ByCreditorId;

use \GoCardlessSDK\DTOs\Creditors\ByCreditorId\Put\Creditors;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public Creditors $creditors;
}
