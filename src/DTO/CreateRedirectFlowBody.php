<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateRedirectFlowBody extends DTO
{
    public CreateRedirectFlowBodyRedirectFlows $redirect_flows;
}
