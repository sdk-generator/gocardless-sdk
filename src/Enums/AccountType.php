<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum AccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
