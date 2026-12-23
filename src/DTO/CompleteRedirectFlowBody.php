<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CompleteRedirectFlowBody extends DTO
{
    public CompleteRedirectFlowBodyRedirectFlows $redirect_flows;
}
