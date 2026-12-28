<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\PayoutItemTaxes;

use \GoCardlessSDK\Enums\PayoutItemTaxes\ItemCurrency;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $amount;

    public ItemCurrency $currency;

    public ?string $destination_amount;

    public string $destination_currency;

    public ?string $exchange_rate;

    public string $tax_rate_id;
}
