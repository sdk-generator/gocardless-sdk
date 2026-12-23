<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OutboundPaymentVerifications extends DTO
{
    public ?OutboundPaymentVerificationsRecipientBankAccountHolderVerification $recipient_bank_account_holder_verification;
}
