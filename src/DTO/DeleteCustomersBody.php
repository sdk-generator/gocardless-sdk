<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"customers":{"additionalProperties":false}}}')]
final class DeleteCustomersBody extends DTO
{
    public stdClass $customers;
}
