<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\RedirectFlows\Post\RedirectFlows;

use \GoCardlessSDK\Enums\RedirectFlows\Post\RedirectFlows\PrefilledBankAccountAccountType;
use \SDKRuntime\Models\DTO;

final class PrefilledBankAccount extends DTO
{
    public ?PrefilledBankAccountAccountType $account_type;
}
