<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum CreditorBankAccountAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
