<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutboundPaymentLinks extends DTO
{
    public string $creditor;

    public string $customer;

    public string $outbound_payment_import;

    public string $recipient_bank_account;
}
