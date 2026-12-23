<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{BalanceCurrency, PayoutPayoutType, PayoutStatus};
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Payout extends DTO
{
    #[Required]
    public int $amount;

    #[Required, NullableField]
    public ?string $arrival_date;

    #[Required]
    public string $created_at;

    #[Required]
    public BalanceCurrency $currency;

    #[Required]
    public int $deducted_fees;

    #[Required]
    public PayoutFx $fx;

    #[Required]
    public string $id;

    #[Required]
    public PayoutLinks $links;

    #[Required]
    public stdClass $metadata;

    #[Required]
    public PayoutPayoutType $payout_type;

    #[Required]
    public string $reference;

    #[Required]
    public PayoutStatus $status;

    #[Required, NullableField]
    public ?string $tax_currency;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
