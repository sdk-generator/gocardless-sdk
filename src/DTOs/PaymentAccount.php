<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\AdditionalProperties;
use \SDKRuntime\Models\DTO;

final class PaymentAccount extends DTO
{
    public int $account_balance;

    public string $account_holder_name;

    public ?string $account_number_ending;

    public ?string $bank_name;

    public ?string $currency;

    public string $id;

    public PaymentAccountLinks $links;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
