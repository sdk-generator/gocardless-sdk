<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Institutions\Get\Response200\Institutions\Item;
use \TypedArray\TypedCollection;

final class GetInstitutionsFromInstitutionResponse200Institutions extends TypedCollection
{
    protected Item $type;
}
