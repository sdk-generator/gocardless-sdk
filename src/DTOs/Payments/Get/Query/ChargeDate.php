<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payments\Get\Query;

use \SDKRuntime\Models\DTO;

final class ChargeDate extends DTO
{
    public string $gt;

    public string $gte;

    public string $lt;

    public string $lte;
}
