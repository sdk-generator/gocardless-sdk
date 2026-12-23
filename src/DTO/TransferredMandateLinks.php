<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TransferredMandateLinks extends DTO
{
    public string $customer_bank_account;

    public string $mandate;
}
