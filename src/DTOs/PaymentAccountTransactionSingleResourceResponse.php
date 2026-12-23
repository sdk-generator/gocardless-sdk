<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentAccountTransactionSingleResourceResponse extends DTO
{
    public PaymentAccountTransaction $payment_account_transactions;
}
