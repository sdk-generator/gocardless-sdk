<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\AccountType;
use \SDKRuntime\Models\DTO;

final class CreateRedirectFlowBodyRedirectFlowsPrefilledBankAccount extends DTO
{
    public ?AccountType $account_type;
}
