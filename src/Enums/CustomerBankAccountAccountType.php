<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum CustomerBankAccountAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
