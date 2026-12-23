<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\BalanceCurrency;
use \SDKRuntime\Models\DTO;

final class PaymentFx extends DTO
{
    public ?string $estimated_exchange_rate;

    public ?string $exchange_rate;

    public string|int|null $fx_amount;

    public ?BalanceCurrency $fx_currency;
}
