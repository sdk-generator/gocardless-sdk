<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Enums\PayoutFxFxCurrency;
use \SDKRuntime\Models\DTO;

final class PayoutFx extends DTO
{
    public ?string $estimated_exchange_rate;

    public ?string $exchange_rate;

    public string|int|null $fx_amount;

    public ?PayoutFxFxCurrency $fx_currency;
}
