<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Institution;
use \TypedArray\TypedCollection;

final class InstitutionArray extends TypedCollection
{
    protected Institution $type;
}
