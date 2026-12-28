<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Institutions\Get;

use \GoCardlessSDK\DTOs\Error;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response422 extends DTO
{
    #[Required]
    public Error $error;
}
