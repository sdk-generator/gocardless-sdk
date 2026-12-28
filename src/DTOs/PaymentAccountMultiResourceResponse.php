<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\PaymentAccountArray;
use \SDKRuntime\Models\DTO;

final class PaymentAccountMultiResourceResponse extends DTO
{
    public PaymentAccountPaginationMeta $meta;

    public PaymentAccountArray $payment_accounts;
}
