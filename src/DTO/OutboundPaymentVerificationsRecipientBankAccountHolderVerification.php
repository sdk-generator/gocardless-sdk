<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\{BankAccountHolderVerificationResult, BankAccountHolderVerificationType};
use \SDKRuntime\Models\DTO;

final class OutboundPaymentVerificationsRecipientBankAccountHolderVerification extends DTO
{
    public ?string $actual_account_name;

    public BankAccountHolderVerificationResult $result;

    public BankAccountHolderVerificationType $type;
}
