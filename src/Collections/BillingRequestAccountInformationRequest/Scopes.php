<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequestAccountInformationRequest;

use \GoCardlessSDK\Enums\BillingRequestAccountInformationRequestScopes;
use \TypedArray\TypedCollection;

final class Scopes extends TypedCollection
{
    protected BillingRequestAccountInformationRequestScopes $type;
}
