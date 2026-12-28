<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\PaymentAccountTransactionArray;
use \SDKRuntime\Models\DTO;

final class PaymentAccountTransactionMultiResourceResponse extends DTO
{
    public PaymentAccountTransactionPaginationMeta $meta;

    public PaymentAccountTransactionArray $payment_account_transactions;
}
