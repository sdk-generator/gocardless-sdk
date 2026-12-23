<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingRequestResourcesMandate extends DTO
{
    public string $id;

    public ?string $reference;
}
