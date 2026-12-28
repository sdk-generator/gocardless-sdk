<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\VerificationDetail;
use \TypedArray\TypedCollection;

final class VerificationDetailArray extends TypedCollection
{
    protected VerificationDetail $type;
}
