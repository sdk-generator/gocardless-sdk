<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\VerificationDetail;
use \TypedArray\TypedCollection;

final class VerificationDetailMultiResourceResponseVerificationDetails extends TypedCollection
{
    protected VerificationDetail $type;
}
