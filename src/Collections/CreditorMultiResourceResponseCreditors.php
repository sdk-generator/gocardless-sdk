<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Creditor;
use \TypedArray\TypedCollection;

final class CreditorMultiResourceResponseCreditors extends TypedCollection
{
    protected Creditor $type;
}
