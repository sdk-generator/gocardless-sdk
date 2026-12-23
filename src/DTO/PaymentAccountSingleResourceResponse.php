<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentAccountSingleResourceResponse extends DTO
{
    public PaymentAccount $payment_accounts;
}
