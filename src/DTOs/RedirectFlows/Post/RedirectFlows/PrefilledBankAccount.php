<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\RedirectFlows\Post\RedirectFlows;

use \GoCardlessSDK\Enums\BillingRequestFlowPrefilledBankAccountAccountType;
use \SDKRuntime\Models\DTO;

final class PrefilledBankAccount extends DTO
{
    public ?BillingRequestFlowPrefilledBankAccountAccountType $account_type;
}
