<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\VerificationDetail;
use \TypedArray\TypedCollection;

final class VerificationDetailMultiResourceResponseVerificationDetails extends TypedCollection
{
    protected VerificationDetail $type;
}
