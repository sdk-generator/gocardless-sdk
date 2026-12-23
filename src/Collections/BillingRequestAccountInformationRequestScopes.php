<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\Enums\BillingRequestAccountInformationRequestScopesItem;
use \TypedArray\TypedCollection;

final class BillingRequestAccountInformationRequestScopes extends TypedCollection
{
    protected BillingRequestAccountInformationRequestScopesItem $type;
}
