<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Enums\AccountType;
use \SDKRuntime\Models\DTO;

final class BillingRequestFlowPrefilledBankAccount extends DTO
{
    public ?AccountType $account_type;
}
