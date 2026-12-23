<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Creditor;
use \TypedArray\TypedCollection;

final class CreditorMultiResourceResponseCreditors extends TypedCollection
{
    protected Creditor $type;
}
