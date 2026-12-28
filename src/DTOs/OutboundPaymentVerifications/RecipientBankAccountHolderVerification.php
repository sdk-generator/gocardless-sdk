<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentVerifications;

use \GoCardlessSDK\Enums\OutboundPaymentVerifications\{
    RecipientBankAccountHolderVerificationResult, RecipientBankAccountHolderVerificationType
};
use \SDKRuntime\Models\DTO;

final class RecipientBankAccountHolderVerification extends DTO
{
    public ?string $actual_account_name;

    public RecipientBankAccountHolderVerificationResult $result;

    public RecipientBankAccountHolderVerificationType $type;
}
