<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\PayerAuthorisation;
use \TypedArray\TypedCollection;

final class EventLinkedPayerAuthorisations extends TypedCollection
{
    protected PayerAuthorisation $type;
}
