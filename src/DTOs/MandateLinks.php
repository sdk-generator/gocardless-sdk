<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MandateLinks extends DTO
{
    public string $creditor;

    public string $customer;

    public string $customer_bank_account;

    public string $new_mandate;
}
