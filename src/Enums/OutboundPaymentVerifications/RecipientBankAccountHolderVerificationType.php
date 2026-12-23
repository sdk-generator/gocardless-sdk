<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums\OutboundPaymentVerifications;

enum RecipientBankAccountHolderVerificationType: string
{
    case ConfirmationOfPayee = 'confirmation_of_payee';
}
