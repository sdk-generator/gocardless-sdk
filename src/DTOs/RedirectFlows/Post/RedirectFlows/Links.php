<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\RedirectFlows\Post\RedirectFlows;

use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $creditor;
}
