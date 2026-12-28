<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutboundPaymentImportEntryLinks extends DTO
{
    public ?string $outbound_payment;

    public string $outbound_payment_import;

    public ?string $recipient_bank_account;
}
