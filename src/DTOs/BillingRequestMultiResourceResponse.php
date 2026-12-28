<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BillingRequestMultiResourceResponse\BillingRequests;
use \SDKRuntime\Models\DTO;

final class BillingRequestMultiResourceResponse extends DTO
{
    public BillingRequests $billing_requests;

    public BillingRequestPaginationMeta $meta;
}
