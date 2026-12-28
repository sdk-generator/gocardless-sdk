<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Enums\BillingRequestFundsSettlement;
use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class BillingRequestPaymentRequest extends DTO
{
    public int $amount;

    public ?int $app_fee;

    public string $currency;

    public ?string $description;

    public BillingRequestFundsSettlement $funds_settlement;

    public BillingRequestPaymentRequestLinks $links;

    public stdClass $metadata;

    #[Length(min: 1, max: 18), NullableField]
    public ?string $reference;

    public bool $retry_if_possible;

    public ?string $scheme;
}
