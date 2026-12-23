<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPaymentVerifications;

use \GoCardlessSDK\Enums\{Result, Type3};
use \SDKRuntime\Models\DTO;

final class RecipientBankAccountHolderVerification extends DTO
{
    public ?string $actual_account_name;

    public Result $result;

    public Type3 $type;
}
