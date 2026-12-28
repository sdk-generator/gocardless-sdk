<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\OutboundPayments\Post\OutboundPayments;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $creditor;

    public string $outbound_payment_import;

    #[Required]
    public string $recipient_bank_account;
}
