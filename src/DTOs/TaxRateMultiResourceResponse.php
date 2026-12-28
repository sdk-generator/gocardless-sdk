<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\TaxRateArray;
use \SDKRuntime\Models\DTO;

final class TaxRateMultiResourceResponse extends DTO
{
    public TaxRatePaginationMeta $meta;

    public TaxRateArray $tax_rates;
}
