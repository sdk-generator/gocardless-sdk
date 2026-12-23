<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SelectInstitutionBillingRequestBody extends DTO
{
    public SelectInstitutionBillingRequestBodyBillingRequests $billing_requests;
}
