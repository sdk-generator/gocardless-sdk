<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\RefundStatus;
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Refund extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $created_at;

    #[Required]
    public string $currency;

    #[Required]
    public RefundFx $fx;

    #[Required]
    public string $id;

    #[Required]
    public RefundLinks $links;

    #[Required]
    public stdClass $metadata;

    #[Required, NullableField]
    public ?string $reference;

    #[Required]
    public RefundStatus $status;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
