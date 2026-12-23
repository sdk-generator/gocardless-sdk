<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\RedirectFlows\ByRedirectFlowId\Actions\Complete;

use \GoCardlessSDK\DTOs\RedirectFlows\ByRedirectFlowId\Actions\Complete\Post\RedirectFlows;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public RedirectFlows $redirect_flows;
}
