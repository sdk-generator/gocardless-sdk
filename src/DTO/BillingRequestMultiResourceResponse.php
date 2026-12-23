<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\BillingRequestMultiResourceResponseBillingRequests;
use \SDKRuntime\Models\DTO;

final class BillingRequestMultiResourceResponse extends DTO
{
    public BillingRequestMultiResourceResponseBillingRequests $billing_requests;

    public BillingRequestPaginationMeta $meta;
}
