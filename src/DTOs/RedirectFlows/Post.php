<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\RedirectFlows;

use \GoCardlessSDK\DTOs\RedirectFlows\Post\RedirectFlows;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public RedirectFlows $redirect_flows;
}
