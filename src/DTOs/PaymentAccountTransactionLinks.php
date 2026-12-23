<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentAccountTransactionLinks extends DTO
{
    public string $outbound_payment;

    public string $payment_bank_account;

    public string $payout;
}
