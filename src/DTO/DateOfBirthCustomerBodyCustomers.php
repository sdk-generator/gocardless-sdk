<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DateOfBirthCustomerBodyCustomers extends DTO
{
    #[Required]
    public string $date_of_birth;
}
