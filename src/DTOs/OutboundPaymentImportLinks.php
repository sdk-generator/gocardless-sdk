<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportLinks extends DTO
{
    public string $creditor;
}
