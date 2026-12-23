<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum BankAccountHolderVerificationStatus: string
{
    case Completed = 'completed';
    case Pending = 'pending';
}
