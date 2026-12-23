<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\VerificationDetailDirector;
use \TypedArray\TypedCollection;

final class VerificationDetailDirectors extends TypedCollection
{
    protected VerificationDetailDirector $type;
}
