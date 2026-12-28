<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CurrencyExchangeRateArray;
use \SDKRuntime\Models\DTO;

final class CurrencyExchangeRateMultiResourceResponse extends DTO
{
    public CurrencyExchangeRateArray $currency_exchange_rates;

    public CurrencyExchangeRatePaginationMeta $meta;
}
