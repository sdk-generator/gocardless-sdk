<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\PaymentAccountTransactionMultiResourceResponsePaymentAccountTransactions;
use \SDKRuntime\Models\DTO;

final class PaymentAccountTransactionMultiResourceResponse extends DTO
{
    public PaymentAccountTransactionPaginationMeta $meta;

    public PaymentAccountTransactionMultiResourceResponsePaymentAccountTransactions $payment_account_transactions;
}
