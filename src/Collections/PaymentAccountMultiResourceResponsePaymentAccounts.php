<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\PaymentAccount;
use \TypedArray\TypedCollection;

final class PaymentAccountMultiResourceResponsePaymentAccounts extends TypedCollection
{
    protected PaymentAccount $type;
}
