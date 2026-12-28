<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Customers\ByCustomerId;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Delete extends DTO
{
    #[Length(max: 0)]
    public stdClass $customers;
}
