<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Customers\ByCustomerId\DateOfBirth\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Customers extends DTO
{
    #[Required]
    public string $date_of_birth;
}
