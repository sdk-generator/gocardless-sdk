<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateOutboundPaymentBodyOutboundPaymentsLinks extends DTO
{
    public string $creditor;

    public string $outbound_payment_import;

    #[Required]
    public string $recipient_bank_account;
}
