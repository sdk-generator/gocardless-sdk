<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Mandates\ByMandateId;

use \GoCardlessSDK\DTOs\Mandates\ByMandateId\Put\Mandates;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public Mandates $mandates;
}
