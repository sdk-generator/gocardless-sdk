<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\CreditorBankAccountAccountType;
use \SDKRuntime\Models\DTO;

final class BillingRequestFlowPrefilledBankAccount extends DTO
{
    public ?CreditorBankAccountAccountType $account_type;
}
