<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RedirectFlowSingleResourceResponse extends DTO
{
    public RedirectFlow $redirect_flows;
}
