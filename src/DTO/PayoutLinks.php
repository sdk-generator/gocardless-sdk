<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PayoutLinks extends DTO
{
    public string $creditor;

    public string $creditor_bank_account;
}
