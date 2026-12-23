<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Customer;
use \TypedArray\TypedCollection;

final class CustomerMultiResourceResponseCustomers extends TypedCollection
{
    protected Customer $type;
}
