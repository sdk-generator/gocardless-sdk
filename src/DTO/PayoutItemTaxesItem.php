<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\BalanceCurrency;
use \SDKRuntime\Models\DTO;

final class PayoutItemTaxesItem extends DTO
{
    public string $amount;

    public BalanceCurrency $currency;

    public ?string $destination_amount;

    public string $destination_currency;

    public ?string $exchange_rate;

    public string $tax_rate_id;
}
