<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\Enums\BankDetailsLookupScheme;
use \TypedArray\TypedCollection;

final class BankDetailsLookupAvailableDebitSchemes extends TypedCollection
{
    protected ?BankDetailsLookupScheme $type;
}
