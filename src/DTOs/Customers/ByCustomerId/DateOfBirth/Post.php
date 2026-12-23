<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Customers\ByCustomerId\DateOfBirth;

use \GoCardlessSDK\DTOs\Customers\ByCustomerId\DateOfBirth\Post\Customers;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Customers $customers;
}
