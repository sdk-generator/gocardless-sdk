<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CurrencyExchangeRateMultiResourceResponseCurrencyExchangeRates;
use \SDKRuntime\Models\DTO;

final class CurrencyExchangeRateMultiResourceResponse extends DTO
{
    public CurrencyExchangeRateMultiResourceResponseCurrencyExchangeRates $currency_exchange_rates;

    public CurrencyExchangeRatePaginationMeta $meta;
}
