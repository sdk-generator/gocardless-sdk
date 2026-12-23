<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Mandate;
use \TypedArray\TypedCollection;

final class MandateMultiResourceResponseMandates extends TypedCollection
{
    protected Mandate $type;
}
