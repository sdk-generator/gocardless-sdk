<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums\RedirectFlows\Post\RedirectFlows;

enum PrefilledBankAccountAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
