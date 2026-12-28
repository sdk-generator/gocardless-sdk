<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum CustomerBankAccountPayerNameVerificationResult: string
{
    case CannotPerformVerification = 'cannot_perform_verification';
    case Close = 'close';
    case Full = 'full';
}
