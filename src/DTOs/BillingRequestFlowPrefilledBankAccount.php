<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Enums\BillingRequestFlowPrefilledBankAccountAccountType;
use \SDKRuntime\Models\DTO;

final class BillingRequestFlowPrefilledBankAccount extends DTO
{
    public ?BillingRequestFlowPrefilledBankAccountAccountType $account_type;
}
