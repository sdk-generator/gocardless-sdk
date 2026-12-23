<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\Enums\BillingRequests\Post\BillingRequests\AccountInformationRequestScopes;
use \TypedArray\TypedCollection;

final class CreateBillingRequestBodyBillingRequestsAccountInformationRequestScopes extends TypedCollection
{
    protected AccountInformationRequestScopes $type;
}
