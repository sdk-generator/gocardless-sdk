<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\MandatePdfs\Post\MandatePdfs;

use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $creditor;

    public string $mandate;
}
