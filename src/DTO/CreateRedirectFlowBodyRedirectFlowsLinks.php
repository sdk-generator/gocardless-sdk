<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateRedirectFlowBodyRedirectFlowsLinks extends DTO
{
    public string $creditor;
}
