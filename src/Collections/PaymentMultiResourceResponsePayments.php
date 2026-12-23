<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Payment;
use \TypedArray\TypedCollection;

final class PaymentMultiResourceResponsePayments extends TypedCollection
{
    protected Payment $type;
}
