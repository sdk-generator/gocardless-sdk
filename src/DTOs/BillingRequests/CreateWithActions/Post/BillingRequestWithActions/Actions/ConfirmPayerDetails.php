<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions\Actions;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class ConfirmPayerDetails extends DTO
{
    public stdClass $metadata;

    public bool $payer_requested_dual_signature;
}
