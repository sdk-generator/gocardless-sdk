<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\BillingRequestTemplate;
use \TypedArray\TypedCollection;

final class BillingRequestTemplateArray extends TypedCollection
{
    protected BillingRequestTemplate $type;
}
