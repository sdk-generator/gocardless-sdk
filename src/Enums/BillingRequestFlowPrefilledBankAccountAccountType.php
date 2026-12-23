<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum BillingRequestFlowPrefilledBankAccountAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
