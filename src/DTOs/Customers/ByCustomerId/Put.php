<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Customers\ByCustomerId;

use \GoCardlessSDK\DTOs\Customers\ByCustomerId\Put\Customers;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public Customers $customers;
}
