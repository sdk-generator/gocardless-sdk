<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{PaymentCurrency, PaymentStatus};
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Payment extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_refunded;

    public ?int $app_fee;

    #[Required, NullableField]
    public ?string $charge_date;

    #[Required]
    public string $created_at;

    #[Required]
    public PaymentCurrency $currency;

    #[Required, NullableField]
    public ?string $description;

    public ?bool $faster_ach;

    #[Required]
    public PaymentFx $fx;

    #[Required]
    public string $id;

    #[Required]
    public PaymentLinks $links;

    #[Required]
    public stdClass $metadata;

    #[Required, NullableField]
    public ?string $reference;

    #[Required]
    public bool $retry_if_possible;

    #[Required, NullableField]
    public ?string $scheme;

    #[Required]
    public PaymentStatus $status;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
