<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TaxRateSingleResourceResponse extends DTO
{
    public TaxRate $tax_rates;
}
