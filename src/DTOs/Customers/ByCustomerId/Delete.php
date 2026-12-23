<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Customers\ByCustomerId;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"customers":{"additionalProperties":false}}}')]
final class Delete extends DTO
{
    public stdClass $customers;
}
