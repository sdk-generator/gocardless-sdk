<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\DTOs\OutboundPaymentVerifications\RecipientBankAccountHolderVerification;
use \SDKRuntime\Models\DTO;

final class OutboundPaymentVerifications extends DTO
{
    public ?RecipientBankAccountHolderVerification $recipient_bank_account_holder_verification;
}
