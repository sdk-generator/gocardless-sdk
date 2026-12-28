<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequests\Post\BillingRequests\AccountInformationRequest;

use \GoCardlessSDK\Enums\BillingRequestAccountInformationRequestScopes;
use \TypedArray\TypedCollection;

final class Scopes extends TypedCollection
{
    protected BillingRequestAccountInformationRequestScopes $type;
}
