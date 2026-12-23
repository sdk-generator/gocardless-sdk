<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\TaxRateMultiResourceResponseTaxRates;
use \SDKRuntime\Models\DTO;

final class TaxRateMultiResourceResponse extends DTO
{
    public TaxRatePaginationMeta $meta;

    public TaxRateMultiResourceResponseTaxRates $tax_rates;
}
