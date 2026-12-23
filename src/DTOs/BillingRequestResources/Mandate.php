<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestResources;

use \SDKRuntime\Models\DTO;

final class Mandate extends DTO
{
    public string $id;

    public ?string $reference;
}
