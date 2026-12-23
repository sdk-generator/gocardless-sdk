<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateCustomerBody extends DTO
{
    public CreateCustomerBodyCustomers $customers;
}
