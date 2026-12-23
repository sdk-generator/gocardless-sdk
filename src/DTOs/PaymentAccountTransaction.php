<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{PaymentAccountTransactionCurrency, PaymentAccountTransactionDirection};
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class PaymentAccountTransaction extends DTO
{
    public int $amount;

    public int $balance_after_transaction;

    public string $counterparty_name;

    public PaymentAccountTransactionCurrency $currency;

    public string $description;

    public PaymentAccountTransactionDirection $direction;

    public string $id;

    public PaymentAccountTransactionLinks $links;

    public string $reference;

    public string $value_date;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
