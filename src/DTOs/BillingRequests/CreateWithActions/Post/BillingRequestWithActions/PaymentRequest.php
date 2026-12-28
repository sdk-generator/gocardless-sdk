<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions;

use \stdClass;
use \GoCardlessSDK\Enums\BillingRequestFundsSettlement;
use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentRequest extends DTO
{
    public string|int $amount;

    public string|int|null $app_fee;

    public string $currency;

    public ?string $description;

    public BillingRequestFundsSettlement $funds_settlement;

    public stdClass $metadata;

    #[Length(min: 1, max: 18), NullableField]
    public ?string $reference;

    public bool $retry_if_possible;

    public ?string $scheme;
}
