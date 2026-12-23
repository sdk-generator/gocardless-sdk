<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\OutboundPayment;
use \TypedArray\TypedCollection;

final class OutboundPaymentMultiResourceResponseOutboundPayments extends TypedCollection
{
    protected OutboundPayment $type;
}
