<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CustomerBankAccountLinks extends DTO
{
    public string $customer;
}
