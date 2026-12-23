<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\RedirectFlows\Post\RedirectFlows;

use \GoCardlessSDK\Enums\AccountType;
use \SDKRuntime\Models\DTO;

final class PrefilledBankAccount extends DTO
{
    public ?AccountType $account_type;
}
