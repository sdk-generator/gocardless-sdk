<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\OutboundPayment;
use \TypedArray\TypedCollection;

final class OutboundPaymentMultiResourceResponseOutboundPayments extends TypedCollection
{
    protected OutboundPayment $type;
}
