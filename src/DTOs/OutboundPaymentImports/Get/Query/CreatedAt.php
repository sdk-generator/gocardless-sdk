<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentImports\Get\Query;

use \SDKRuntime\Models\DTO;

final class CreatedAt extends DTO
{
    public string $gt;

    public string $gte;

    public string $lt;

    public string $lte;
}
