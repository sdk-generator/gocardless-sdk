<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Refund;
use \TypedArray\TypedCollection;

final class RefundMultiResourceResponseRefunds extends TypedCollection
{
    protected Refund $type;
}
