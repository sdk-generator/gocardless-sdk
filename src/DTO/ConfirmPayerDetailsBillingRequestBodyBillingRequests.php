<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class ConfirmPayerDetailsBillingRequestBodyBillingRequests extends DTO
{
    public stdClass $metadata;

    public bool $payer_requested_dual_signature;
}
