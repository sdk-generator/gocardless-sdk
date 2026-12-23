<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Customers;

use \GoCardlessSDK\DTOs\Customers\Post\Customers;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Customers $customers;
}
