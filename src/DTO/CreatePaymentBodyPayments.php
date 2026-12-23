<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \stdClass;
use \GoCardlessSDK\Enums\{PaymentCurrency, PaymentPsuInteractionType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreatePaymentBodyPayments extends DTO
{
    #[Required]
    public string|int $amount;

    public string|int|null $app_fee;

    public ?string $charge_date;

    #[Required]
    public PaymentCurrency $currency;

    public ?string $description;

    public ?bool $faster_ach;

    #[Required]
    public CreatePaymentBodyPaymentsLinks $links;

    public stdClass $metadata;

    public PaymentPsuInteractionType $psu_interaction_type;

    public ?string $reference;

    public bool $retry_if_possible;
}
