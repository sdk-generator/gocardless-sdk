<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\PaymentAccountMultiResourceResponsePaymentAccounts;
use \SDKRuntime\Models\DTO;

final class PaymentAccountMultiResourceResponse extends DTO
{
    public PaymentAccountPaginationMeta $meta;

    public PaymentAccountMultiResourceResponsePaymentAccounts $payment_accounts;
}
