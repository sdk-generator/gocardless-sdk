<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestFlows\ByBillingRequestFlowId\Actions\Initialise\Post;

use \GoCardlessSDK\DTOs\Error;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response500 extends DTO
{
    #[Required]
    public Error $error;
}
