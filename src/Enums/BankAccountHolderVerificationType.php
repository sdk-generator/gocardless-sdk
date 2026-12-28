<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum BankAccountHolderVerificationType: string
{
    case ConfirmationOfPayee = 'confirmation_of_payee';
}
