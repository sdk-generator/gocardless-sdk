<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Refund;
use \TypedArray\TypedCollection;

final class RefundMultiResourceResponseRefunds extends TypedCollection
{
    protected Refund $type;
}
