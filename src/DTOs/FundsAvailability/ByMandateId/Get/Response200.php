<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\FundsAvailability\ByMandateId\Get;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public bool $available;
}
