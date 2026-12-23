<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \stdClass;
use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{OutboundPaymentCurrency, OutboundPaymentScheme, OutboundPaymentStatus};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class OutboundPayment extends DTO
{
    public int $amount;

    public string $created_at;

    public OutboundPaymentCurrency $currency;

    public string $description;

    public string $execution_date;

    #[Required]
    public string $id;

    public bool $is_withdrawal;

    public OutboundPaymentLinks $links;

    public ?stdClass $metadata;

    public string $reference;

    public OutboundPaymentScheme $scheme;

    public OutboundPaymentStatus $status;

    public ?OutboundPaymentVerifications $verifications;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
