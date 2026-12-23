<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\PayerAuthorisationIncompleteField;
use \TypedArray\TypedCollection;

final class PayerAuthorisationIncompleteFields extends TypedCollection
{
    protected PayerAuthorisationIncompleteField $type;
}
