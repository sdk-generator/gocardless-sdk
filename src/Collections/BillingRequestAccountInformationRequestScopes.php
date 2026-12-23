<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\Enums\Scopes;
use \TypedArray\TypedCollection;

final class BillingRequestAccountInformationRequestScopes extends TypedCollection
{
    protected Scopes $type;
}
