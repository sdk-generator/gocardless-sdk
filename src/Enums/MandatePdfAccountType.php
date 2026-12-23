<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum MandatePdfAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
